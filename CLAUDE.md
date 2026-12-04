# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

`README.md` is the API documentation — read it for usage and keep it in sync when behavior changes.
`resources/boost/skills/unit-conversions/SKILL.md` is the same API as an agent skill. That path is where
Laravel Boost discovers skills shipped by an installed package, so do not move it.
`CONTRIBUTING.md` is the full procedure for adding a unit or a family, including the identifier and
test-writing rules; read it before touching either, and keep it in sync too.
`docs/units.md` is the per-family unit reference (magic methods, identifiers, symbol, base unit), and
a test holds it to `src/`.

## Commands

```bash
composer install
composer check     # lint + pint + stan + test
composer test      # phpunit
composer coverage  # phpunit with coverage, failing below 100% of src/; needs a coverage driver
composer stan      # phpstan, level 10, over src/ and tests/
composer pint      # applies formatting (CI runs pint --test, so run this before pushing)

vendor/bin/phpunit tests/LengthTest.php
vendor/bin/phpunit --filter=test_converts_a_unit_to_the_base_unit
```

PHP 8.5 or later with `intl`; CI's Validate job runs on 8.5 and 8.6. No runtime dependencies:
`format()` uses `NumberFormatter` directly and only reaches for
`Illuminate\Support\Number::defaultLocale()` when that class happens to be loadable, so a Laravel
application's `Number::useLocale()`/`withLocale()` still carries into it. The oldest Laravel
supported is 13, which composer.json enforces by conflicting with `illuminate/support` below it. CI's
"Lowest dependencies" job installs the oldest versions composer.json allows, so anything that needs a
newer Laravel fails there.

`src/Casts/AsUnit.php` implements Laravel's `CastsAttributes`, but only a model that uses it ever loads
it, so it adds no runtime dependency either. `illuminate/database` is a dev dependency for its tests and
PHPStan, and a `suggest` for apps. It turns Eloquent's object caching off (`$withoutObjectCaching`):
otherwise an assigned `Pound` would be handed back as it was, not as the column's `Kilogram`.
`tests/Parcel.php` is the model its tests use. Nothing is ever saved, so they need no database.

## Architecture

Three-level hierarchy, and the depth is load-bearing:

```
Unit (abstract)  →  Length (abstract family)  →  Meter (final unit)
```

`Unit::familyOf()` resolves a family by walking `get_parent_class()` up to the direct child of `Unit`.
Inserting an intermediate abstract class between a family and its units breaks family resolution — and
with it compatibility checks and `to()`. Unit classes are `final` and hold no state beyond the
inherited `readonly float $value`; their behavior is entirely protected property defaults (`$factor`,
`$symbol`, `$precision`) plus a conversion trait, and a `CLDR_UNIT` constant that `formatLong()` names
the unit by. That one is a constant, not a property, because a property costs every instance memory.
`Currency` overrides `skeleton()` to name a currency by its code instead, so its units declare none.

Conversion always routes through the family's base unit. `to()` resolves its argument with
`resolveUnitClass()` and hands the class to `convertTo()`, which reads `toBaseValue()` and passes it to
`$target::fromBase()` (instance `fromBaseValue()` via a throwaway `new static(0)`, since `__construct`
is `final` and those methods are non-static). `from()` splits the same way, into `fromUnit()`.

The package's own conversions (comparisons, `divide()`, `sum()`, `amountInThisUnit()`, the magic
methods) already hold a class they know is a unit, so they call `convertTo()`/`fromUnit()` directly
and skip resolving it again. That, together with two caches, roughly halves the cost of a
conversion. `$families` holds each class's family, and `$magicMethods` the unit each magic method
names. Both are keyed only by class and method names that come from code, and `resolveUnitClass()`
returns the declared spelling of a class name, so neither cache can grow without limit in a
long-running worker. Do not add a cache keyed by identifier strings: those come from user input, so
every variation in case or whitespace would become a new entry. `$identifiers` holds each family's
`IDENTIFIERS` turned around, so `classFromIdentifier()` is a key lookup; it is keyed by class and
holds only registered identifiers, never what was looked up. `format()`'s `$formatters` and
`formatLong()`'s `$messageFormatters` are the caches keyed by something an app may take from a request,
its locale, so each keeps only the 16 most recent.

Two conversion traits in `src/Concerns/`: `BaseUnit` (identity, for the base unit itself) and
`SymmetricalUnit` (single `$factor` = base units per one of this unit). Anything non-linear —
`Temperature` offsets, `FuelEconomy` reciprocals — implements `toBaseValue()`/`fromBaseValue()` by hand.
`Currency` implements them on the *family* instead of per unit, because the factor is an exchange rate
fetched from api.frankfurter.dev's v2 API (`/v2/rate/USD/{code}`, optional `?date=`) at conversion
time — note v1 exists and carries only the 30 ECB currencies. Its units declare only their ISO code as
`$symbol`, and a `$precision` where it differs. The four precious metals also set `$pricedInDollars`:
the feed rounds rates to five decimals, which leaves a troy ounce of gold at two significant digits
per dollar, so a metal is fetched as `/rate/XAU/USD` and inverted. `FakeExchangeRates` answers either
direction from the same per-dollar rate. It also overrides `__call()`/`__callStatic()` as bare pass-throughs, only so their `@throws`
can name `ExchangeRateException`: PHPStan takes the magic methods' exceptions from there, and without
it, an app's `catch` for a missing rate is reported as dead code. Do not delete them as redundant, and do
not move the exception up to `Unit`, where it would claim `Length` conversions can throw it.
`CurrencyTest` catches the exception around a magic conversion, so `composer stan` fails if they go.
Beyond that, `useDate()`/`withDate()`, `flushRates()`/`flushState()`, a process-lifetime rate cache
(which remembers failed fetches too, so an outage costs one timeout rather than one per conversion),
`resolveRatesUsing()` and the test fake (`fake()` plus
`assertFetched()`/`assertNotFetched()`/`assertNothingFetched()`) are the whole of its extra API. That
state is static, so it outlives a request under Octane: anything added to it must be reset by
`flushState()`. The one exception is the resolver from `resolveRatesUsing()`, which puts an app's
cache in front of the feed, since a process under PHP-FPM lasts one request. It is configuration set
once at boot, so `flushState()` keeps it, and `fake()` bypasses it so a test's rates never reach an
app's cache. It takes any callable, so it must never depend on Laravel's cache. The assertions are the only reference `src/` makes to
PHPUnit, and it is loaded only when one is called, so production still has no dependency on it.
Any signature there must stay `float|int`, or `Concerns\BaseUnit` stops being compatible with it.

A family carries three things that must stay consistent with each other:

1. `protected string $baseUnit`
2. `protected const array IDENTIFIERS` — the single identifier registry, each unit class with its
   lowercased identifiers, in the order `units()` and `docs/units.md` list them. `Unit` implements
   `classFromIdentifier()` over it, matched on a trimmed, lowercased string
3. the `@method` docblock — the only thing making `fromX()`/`toX()` visible to the IDE and PHPStan

`__call`/`__callStatic` snake-case everything after `to`/`from` and look it up as an identifier, so a
magic method only works if the long identifier is exactly that snake form (`toNauticalMiles()` →
`nautical_miles`). Non-ASCII shorthands (`µm`) are reachable only through `from()`/`to()`.

`from()` means different things depending on the receiver: on a family it returns the named unit
as-is; on a concrete unit it converts into that class. See `Unit::from()`.

The package's own exceptions implement the marker interface `Exceptions\UnitConversionException`, so
apps can catch them all at once. Each one also extends the standard exception for its kind:
`InvalidArgumentException` for a wrong unit, `RuntimeException` for a rate the feed cannot give. A new
exception follows the same pattern.

`Unit`'s arithmetic and comparisons live in two traits, `Concerns\Arithmetic` and
`Concerns\Comparisons`. They exist only to keep `Unit` readable, and `@phpstan-require-extends Unit`
keeps them off anything else. They are not conversion traits like `BaseUnit`/`SymmetricalUnit`: a unit
never uses them itself. `ensureInFamily()` stays in `Unit`, because both traits need it for their
static methods (`min()`/`max()`/`sum()`/`average()`): a lone value passed to one of those is never
converted, so nothing else would check its family.

`Temperature` overrides `amountInThisUnit()` so `add()`/`subtract()` treat a `Unit` operand as a
temperature *difference* rather than an absolute reading. `sum()`/`average()` deliberately don't chain
`add()`: they convert every value with `to()`, as a reading, which is what makes an average of 20 °C and
71.6 °F come out as 21 °C. A ratio (`divide()` by a unit) is taken in the base unit, like a comparison,
so it doesn't depend on the scale.

Comparisons (`compareTo()` and the `is*()` methods built on it, plus the static `min()`/`max()`)
deliberately bypass `amountInThisUnit()`. They compare both sides in the family's base unit, so
temperatures compare as readings, and `$a > $b` always agrees with `$b < $a`, even for `FuelEconomy`,
whose km/l and l/100km run in opposite directions. `Currency` overrides `compareTo()` and `divide()` so
amounts in one currency skip the rate, which would only scale both alike: it compares them as dollars.
No other family may skip the base unit, since a raw value is ordered wrong for l/100km and scaled wrong
for Celsius. Do not route the traits through a shared hook for this either: one extra call cost
comparisons 25–35%. Equality has a relative 1e-9 tolerance, and every other comparison derives from
`compareTo()`, so they stay consistent with it.

## Tests

Plain PHPUnit, no other test dependency. `tests/FamilyTestCase.php` declares the shared contract
(identifier resolution, and a round trip through the base unit in both directions) as three
data-provider-driven tests, plus one that an unknown identifier throws `InvalidUnitException`, and
`assertUnitValue()` for the tolerance. A family's test is a `final`
subclass that sets `$family`, `$baseUnit` and optionally `$tolerance`, implements the static
`identifiers()`/`conversions()` providers, and adds whatever tests are specific to it.

CI enforces **100% line coverage** of `src/`: every new code path needs a test, and unreachable
defensive branches are not acceptable — delete them instead. PHPUnit cannot require a minimum itself,
so `composer coverage` (which CI runs) writes a Clover report and `tests/require-full-coverage.php`
fails the run unless every line is covered, and when it measured none. `phpunit.xml` also fails a run
on any warning, notice or deprecation it reports.
`tests/UnitTest.php` is where the shared `Unit` behavior lives (magic methods, `add`/`subtract`,
`round`, `format`, the exception paths). It uses `Area` as an arbitrary concrete family; family tests
only cover what is specific to them.

`tests/FakeExchangeRates.php` is a stream wrapper registered over `https` for the length of a
`CurrencyTest` case, which is how the fetch path reaches 100% without a request leaving the machine.
It records the URLs asked for and serves only the code the query names, for the day it asks unless
`$answersFor` stands in for the feed's fallback to an earlier one. The fetch catches PHP's warnings
with a handler of its own for the length of the call, which is how the first one ends up in the
exception message and why PHPUnit never sees them. `format()` formats the result of `round()` rather
than the raw value, so the two always agree: a tie goes away from zero (intl's own default is half to
even), and `round()`'s `+ 0.0` keeps a value rounded to zero from printing as "-0.00".

Two PHPUnit traps: data providers are `public static`, so anything a row derives from — the rates in
`CurrencyTest`, the gallons in `VolumeTest` — has to be a class constant rather than a property; and
PHPUnit's assertion failures are `RuntimeException`s, so a test that catches an exception it provoked
must provoke something narrower, or it swallows its own failures. `ExchangeRateException` is a
`RuntimeException` too, so catch it or `UnitConversionException` by name, never by that parent.
`tests/MagicMethodTest.php` discovers the families from `src/` and holds each family's `@method`
docblock against `classFromIdentifier()`, so drift between the two fails the suite. It also pins the
three-level hierarchy: each family abstract and directly under `Unit`, each unit final and directly
under its family. It also requires every unit's JSON to read back as that unit through `from()`, which
means no two units in a family can share a symbol, and `units()` to list every unit class in the
family's directory, and every unit to have a name intl knows through its `CLDR_UNIT`, except the ones
in its `UNNAMED` list. `tests/UnitsDocumentationTest.php` holds `docs/units.md` to `src/` the same way,
unit order included. It reads `IDENTIFIERS` and `units()` at runtime, and regex-reads only the
`@method` docblock.

Expected values in `conversions` must be the real-world constants, not the factor the unit was
implemented with — that is what makes the suite pin physical correctness instead of the code.
`assertUnitValue()` allows a 1e-5 relative tolerance because factors are stored to six significant
digits; a family with exact factors overrides `$tolerance` with a tighter one.

## Adding a unit or family

**Follow `CONTRIBUTING.md`** — it is the authoritative procedure and covers the parts that are easy to
get wrong: identifier casing and snake-case traps, lowercased symbol collisions, imperial versus US
naming, and deriving test expectations from real-world definitions instead of the factor. The short
version is: new final class with a trait + `$factor` + `$symbol`, register in `IDENTIFIERS`,
add the `@method` entries, add rows to the family's `identifiers()` and `conversions()` providers, add
the row to `docs/units.md`.