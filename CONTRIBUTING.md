# Contributing

This document covers the one thing people actually come here to do: add a unit, or add a whole
family. `README.md` is the API documentation — read that first if you have not used the package yet,
because everything below assumes you know what a family, a unit and a base unit are.

## Getting set up

```bash
composer install
composer check     # parallel-lint, pint --test, phpstan (level 10), phpunit — run this before pushing
composer pint      # applies formatting
composer test      # phpunit only
composer coverage  # phpunit with coverage, failing below 100% of src/; needs Xdebug or PCOV
```

CI runs `composer check` plus `composer coverage`, and **fails below 100% line coverage of `src/`**.
That is not a stylistic preference: it is what stops a unit from shipping with a factor nothing ever
multiplied.

## What the design will not let you do

Three constraints are load-bearing. Break one and the failure is confusing rather than obvious.

1. **The hierarchy is exactly three levels**: `Unit` → family (`Length`) → unit (`Meter`).
   `Unit::familyOf()` resolves a family by walking `get_parent_class()` up to the direct child of
   `Unit`. An intermediate abstract class between a family and its units silently becomes "the
   family", which breaks compatibility checks and `to()`. `tests/MagicMethodTest.php` fails the suite
   if you try it — but the failure is only obvious because that test spells it out.
2. **Units are `final` and hold no state** beyond the inherited `readonly float $value`. Behavior is
   protected property defaults (`$factor`, `$symbol`, `$precision`), the `CLDR_UNIT` constant, and one
   conversion trait. If you feel the need for a constructor or a new property, you are solving the
   wrong problem — `__construct` is `final` on purpose.
3. **Conversion always routes through the base unit.** `to()` takes the value in the base unit
   (`toBaseValue()`), then hands it to `$target::fromBase()`. Apart from returning a unit unchanged when
   it is converted into its own unit, there is no unit-to-unit shortcut, and adding one would double
   the number of constants to keep correct.

## Adding a unit to an existing family

Worked example: a fathom in `Length`, which is 6 feet, so exactly 1.8288 m.

### 1. The class

`src/Length/Fathom.php`:

```php
<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

/**
 * Six feet, as used for water depth on nautical charts.
 */
final class Fathom extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'fathom';

    protected float|int $factor = 1.8288;

    protected string $symbol = 'ftm';
}
```

- **Name it in the singular**, after the unit itself: `Kilometer`, `PoundPerSquareInch`, `WattHour`.
- **`$factor` is the number of base units in one of this unit.** Not the other way round, and not the
  conversion you happen to have looked up.
- **Prefer an exact value, and show your work.** Where the definition is a ratio or a product, write it
  as one: `protected float|int $factor = 1.609344 / 3.785411784;` documents itself in a way that
  `0.425144` does not. Six significant digits is the floor, more is better.
- **Add a class docblock whenever the name is ambiguous** — anything that differs between the imperial
  and US customary systems, anything with a "conventional" or "international table" definition, anything
  a reader might reasonably expect to mean something else. Say what it *is* and what it *is not*:
  `Gallon`, `Calorie` and `MillimeterOfMercury` are the examples to copy.
- **`CLDR_UNIT` is how `formatLong()` gets the unit's name** in every language: the unit's
  [CLDR identifier](https://www.unicode.org/reports/tr35/tr35-general.html#Unit_Identifiers), in the
  singular, such as `nautical-mile`, `square-meter` or `liter-per-100-kilometer`. Mind the system: CLDR's
  plain `gallon` is the US one, so `Gallon` is `gallon-imperial` and `GallonUs` is `gallon`. Leave the
  constant out only when CLDR has no name for the unit, and add the class to `UNNAMED` in
  `tests/MagicMethodTest.php`, which fails for a unit intl cannot name unless it is listed there.
  `LongTon`, `HorsepowerMetric` and `Pint` are the ones so far. A currency needs none: intl names it by
  its ISO code.
- **`$precision` defaults to 2.** Set `0` where a fractional value is meaningless in practice (`Pascal`,
  `Milliliter`, `Micrometer`). Match the unit's siblings rather than inventing a new convention.
- **Non-linear scales do not use a trait.** If the conversion has an offset or is a reciprocal,
  implement `toBaseValue()` and `fromBaseValue()` by hand — see `Temperature\Fahrenheit` and
  `FuelEconomy\LiterPerHundredKilometers`. The base unit itself uses `Concerns\BaseUnit` and declares
  no factor at all.

### 2. Register the identifiers

In the family's `IDENTIFIERS`, in magnitude order next to its siblings:

```php
Fathom::class => ['ftm', 'fathoms'],
```

That order is the order `units()` lists the family in, and `docs/units.md` follows it. A unit class
that is missing here fails `tests/MagicMethodTest.php`.

The rules here are unforgiving, so check all of them:

- **Identifiers must be lowercase.** `resolveUnitClass()` lowercases and trims before the lookup, so an
  identifier with a capital in it never matches, and its row in the family's test fails. `'US gal'`
  would never match; `'us gal'` is what makes `Volume::from(1, 'US gal')` work.
- **Two identifiers per unit**: the symbol (`'ftm'`) and the plural long form (`'fathoms'`). Uncountable
  names stay as they are — `'horsepower'`, `'hertz'`.
- **The symbol has to read back as this unit.** A unit's JSON carries its symbol, which `from()` reads
  back, so the lowercased symbol must be one of this unit's identifiers and no sibling may share it.
  `tests/MagicMethodTest.php` fails otherwise. That is why the imperial mpg formats as `mpg (imp)`.
- **The long identifier must be exactly the snake-case of the magic method name**, because `__call()`
  snake-cases everything after `to`/`from` and looks that up. `toNauticalMiles()` → `nautical_miles`.
  Watch out for consecutive capitals: `Str::snake('GallonsUS')` is `gallons_u_s`, not `gallons_us`,
  which is why the class is `GallonUs` while the method is `fromUsGallons()`.
- **Check for a lowercased collision before you commit to a symbol.** A family cannot hold two units
  whose symbols differ only in case. That is why there is no millihertz, millipascal, millijoule or
  milliwatt: `mHz`/`MHz`, `mPa`/`MPa`, `mJ`/`MJ`, `mW`/`MW`. When you hit one, leave the unit out and
  comment the colliding entry saying why — do not invent a disambiguating symbol nobody writes.
- **Non-ASCII symbols are reachable through `from()`/`to()` only**, never through a magic method. Add
  both spellings for micro units: `"\u{00B5}g"` (micro sign) and `"\u{03BC}g"` (Greek mu).
- **Imperial wins the plain name.** Where a unit exists in both systems, the unsuffixed class is the
  imperial one and the US liquid one takes a `Us` suffix with a `'us …'` symbol — `Gallon`/`GallonUs`,
  `Pint`/`PintUs`. `FuelEconomy` predates this rule and does the opposite; do not spread it further.

### 3. Add the `@method` entries

The docblock on the family is the *only* thing that makes `fromX()`/`toX()` visible to your IDE and to
PHPStan, so a missing entry means level-10 errors for anyone who calls it. Add both, in the same order
as `IDENTIFIERS`:

```php
 * @method static Fathom fromFathoms(float|int $value)
 * ...
 * @method Fathom toFathoms()
```

`tests/MagicMethodTest.php` reads every family docblock and checks the entries against
`classFromIdentifier()`: each one has to resolve, has to be documented as returning the class it
actually resolves to, has to be `static` for `fromX()` and not for `toX()`, and every unit class in the
family directory needs both. So a typo, a wrong return type or a forgotten entry fails the suite — but
only after you have run it.

### 4. Extend the family's test

See [Writing the tests](#writing-the-tests). Two rows: one in `identifiers` per accepted identifier,
one in `conversions` for the unit itself.

### 5. List it in `docs/units.md`

Add a row to the family's table, in the same order as `IDENTIFIERS`. It needs the class, its
`fromX()` methods, its identifiers in the order `IDENTIFIERS` lists them, and its symbol.
`tests/UnitsDocumentationTest.php` reads the same four things from the family, and fails until the row
matches exactly and sits in the same place. If the name is ambiguous enough to need a class docblock, add a
sentence under the table as well, like the ones under `Volume`.

### 6. Update the README when the behavior is surprising

The README's Notes section is where the non-obvious decisions live — an excluded unit, a system
ambiguity, a symbol that had to be spelled unusually. If your unit needed a paragraph of reasoning in
this pull request, it needs a line there.

## Adding a currency

`Currency` breaks three of the rules above on purpose, so follow its own shape rather than the
worked example:

- The class is named after the currency, not its code: `UnitedStatesDollar`, not `Usd`. `Try` cannot
  be a class name at all, so the codes were never a workable convention for the whole feed.
- A currency declares a `$symbol` — its ISO 4217 code, which doubles as the display symbol — and
  nothing else. No trait and no `$factor`: the family implements `toBaseValue()`/`fromBaseValue()`
  once for all of them, because a rate is fetched rather than defined. Set `$precision = 0` where
  ISO 4217 gives the currency no minor unit, as it does for the yen, the won and the króna.
- When one unit is worth far more than a dollar, as a troy ounce of a precious metal is, also set
  `$pricedInDollars = true`. The feed rounds a rate to five decimals, which would leave gold at two
  significant digits per dollar, so such a unit is asked for as the dollar price of one unit instead.
- The identifiers are the lowercased code plus the name in **both** numbers — `'eur'`, `'euro'`,
  `'euros'` — and a `fromX()`/`toX()` pair of `@method` entries for each name. Use the plural English
  borrows along with the word where it has one: `'swedish_kronor'`, `'romanian_lei'`. Where English has
  no separate plural, the singular stands alone, as `'japanese_yen'` and `'south_korean_won'` do.

Only a currency api.frankfurter.dev publishes can be added — anything else has no rate to fetch. Its
v2 API carries more than 160 currencies, and `/v2/currencies` is the list, with the name, symbol and
date range of each, though check the start date against the feed itself: the metals start a day later
than the list says. The package registers the euro, the 29 currencies the European Central Bank
publishes a daily euro reference rate for, the new Taiwan dollar, and the four precious metals. Add a
currency beyond that when someone needs it, not for completeness: the feed also carries special
drawing rights, currencies pegged one to one to another, and currencies whose official rate is far
from the one people actually trade at.

`tests/FakeExchangeRates.php` stands in for the feed, so add the currency's rate for 2020-03-13 to the
`RATES` constant in `tests/CurrencyTest.php` and write the expected value as `1 / self::RATES['XXX']`,
which is the only thing a rate-backed conversion can pin.

Then add its row to the `Currency` table in `docs/units.md`. The **Rates since** column is the
`start_date` from `/v2/currencies`, but check the first years of rates before you trust it: when a
currency was redenominated after that date, the feed may quote the days before it in the old unit, and
the rate jumps by a power of ten on the switch. If it does, give the first day in the new unit, and
say so under the table and in the class docblock, as `PolishZloty` does.

## Adding a family

Worked example: an `Angle` family. Same steps as above for each unit, plus the following.

### 1. Pick the base unit

Everything converts through it, so pick the one that makes the other factors *exact* and cheap to
verify. Prefer the SI unit: `Pascal`, `Joule`, `Watt`, `Second`. Where the SI unit is impractically
large or small for the family's real use, the package prefers the everyday unit (`Gram` for `Mass`,
`Hertz` for `Frequency`) — that is a judgment call, but make it once and never revisit it, because
changing a base unit rewrites every factor in the family.

The base unit uses `Concerns\BaseUnit` and has no `$factor`:

```php
final class Radian extends Angle
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'radian';

    protected string $symbol = 'rad';
}
```

### 2. The family class

`src/Angle.php` — abstract, extends `Unit` directly, and does exactly three things: declare
`IDENTIFIERS` and `$baseUnit`, and carry the `@method` docblock.

```php
<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Angle\Degree;
use TimeKing\UnitConversions\Angle\Radian;

/**
 * @method static Angle from(float|int $value, string $unit)
 * @method static Radian fromRadians(float|int $value)
 * @method static Degree fromDegrees(float|int $value)
 * @method Angle to(string $unit)
 * @method Radian toRadians()
 * @method Degree toDegrees()
 */
abstract class Angle extends Unit
{
    protected const array IDENTIFIERS = [
        Radian::class => ['rad', 'radians'],
        Degree::class => ['deg', 'degrees'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Radian::class;
}
```

Keep the shape identical to the existing families: `from` first in the docblock, then the `fromX()`
entries in magnitude order, then `to`, then the `toX()` entries in the same order, matching
`IDENTIFIERS`. Consistency here is what makes a diff readable.

### 3. Write the family's test

A new `tests/AngleTest.php` extending `FamilyTestCase`. Do **not** re-test the shared `Unit`
behavior — magic methods, `add()`/`subtract()`, `round()`, `format()` and the exception paths live in
`tests/UnitTest.php` and are tested once for the whole package.

### 4. Update the README and `docs/units.md`

In the README, update the family list and count at the top, and add to the Notes section if the family
carries an ambiguity or an excluded unit. In `docs/units.md`, add a `## Angle` section in alphabetical
order, with a `Base unit:` line and the table. The heading has to be the family's class name exactly,
because that is how `tests/UnitsDocumentationTest.php` matches the section to the family.

## Writing the tests

The tests are plain **PHPUnit**. A family's test is a `final` subclass of `tests/FamilyTestCase.php`,
which declares the shared contract as three data-provider-driven tests: each identifier resolves to
its class, and every unit round-trips through the base unit in both directions. A fourth checks that
an unknown identifier throws `InvalidUnitException`. The subclass only names the family and supplies
the rows. `tests/MagicMethodTest.php` covers the families
separately — it discovers them from `src/`, so a new one needs nothing registered there.

```php
final class AngleTest extends FamilyTestCase
{
    protected string $family = Angle::class;

    protected string $baseUnit = 'rad';

    // -----------------

    public static function identifiers(): array
    {
        return [
            'radian symbol' => ['rad', Radian::class],
            'radian plural' => ['radians', Radian::class],
            'degree symbol' => ['deg', Degree::class],
            'degree plural' => ['degrees', Degree::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'radian' => ['rad', Radian::class, 1, 1.0],
            // A full turn is 360 degrees or 2π radians.
            'degree' => ['deg', Degree::class, 360, 2 * M_PI],
        ];
    }
}
```

Anything specific to the family goes in `test_` methods on that class — see `TemperatureTest.php` for
offsets and `FuelEconomyTest.php` for the inverse round trip. Use `assertUnitValue()` from
`FamilyTestCase` for any converted value.

The providers are `public static`, as PHPUnit requires, so anything the rows derive from has to be a
class constant rather than a property.

### The rule that matters: never test the factor with the factor

The expected value in `conversions` must be the **real-world constant, derived independently of the
implementation**. If you copy the number out of the class you just wrote, the test passes by
construction and pins nothing at all — it will keep passing after someone fat-fingers a digit into
both places.

```php
// Bad — this asserts that 907184.74 equals 907184.74.
'short ton' => ['short tn', ShortTon::class, 1, 907184.74],

// Good — this asserts a short ton really is 2000 avoirdupois pounds.
'short ton' => ['short tn', ShortTon::class, 1, 2000 * 453.59237],
```

Write the expectation the way the unit is *defined*, and let PHP do the arithmetic:

```php
'cubic yard'  => ['yd3', CubicYard::class, 1, 0.9144 ** 3],            // a yard is exactly 0.9144 m
'horsepower'  => ['hp', Horsepower::class, 1, 550 * 0.3048 * 4.4482216152605],  // 550 ft·lbf/s
'us quart'    => ['US qt', QuartUs::class, 1, self::US_GALLON / 4],    // a quarter of a US gallon
'watt hour'   => ['Wh', WattHour::class, 1, 3600.0],                   // a watt sustained an hour
```

Where several units divide the same defining volume or mass, hoist it into a class constant
(`US_GALLON` in `VolumeTest.php`) instead of repeating a long literal. Add a
one-line comment naming the definition — those comments are the only place the physics is written down,
and they are what a future reader checks against a reference.

Pick a value that makes the arithmetic legible, not always `1`: `'degree' => [..., 360, 2 * M_PI]` and
`'revolution per minute' => ['rpm', ..., 60, 1.0]` say something a value of 1 would bury in decimals.

### Tolerance

`assertUnitValue()` allows a **1e-5 relative** difference, because factors are stored to six
significant digits. A family whose factors are exact by definition overrides `$tolerance` with a
tighter one, as `AreaTest.php` does. Two consequences:

- Do not write an expectation that depends on more precision than that.
- Two units within 1e-5 of each other are indistinguishable to this suite, so a separate class for each
  is untestable ceremony. Fold them: `'torr'` resolves to `MillimeterOfMercury`, which differs by about
  one part in seven million, and the class docblock says so.

### Covering everything

- `identifiers` needs **one row per accepted identifier**, not per unit — every identifier in
  `IDENTIFIERS`, including both micro spellings and any alternate symbol. Nothing else checks that an
  identifier resolves, so an unlisted one goes untested.
- `conversions` needs **one row per unit**, in the same order as the family, so the two files can be
  read side by side.
- Provider keys become the data set name in the failure output. `'us fluid ounce'` tells you which row
  broke; `'0'` does not.
- A hand-written `toBaseValue()`/`fromBaseValue()` pair is covered by the two round-trip tests, since
  they convert in both directions. A conditional inside one of them is not — and if you cannot reach a
  branch from a test, delete the branch. Unreachable defensive code is not acceptable here; it is how
  the 100% gate stays honest.

## Before you open a pull request

```bash
composer pint      # CI runs pint --test and will fail on formatting
composer check
XDEBUG_MODE=coverage composer coverage
```

And the checklist:

- [ ] Unit class is `final`, in the family's namespace, with a trait and no state.
- [ ] `$factor` is base-units-per-one-of-this-unit, exact where the definition allows, written as the
      expression it comes from.
- [ ] Class docblock states the definition if the name is ambiguous in any system.
- [ ] `CLDR_UNIT` set to the unit's CLDR identifier for the right system, or the class listed in
      `UNNAMED` in `tests/MagicMethodTest.php` when CLDR has no name for it.
- [ ] Identifiers registered lowercase, symbol plus plural long form, no lowercased collision with a
      sibling.
- [ ] Long identifier matches the snake-case of the magic method exactly, verified by actually calling
      it once.
- [ ] `@method` entries added for both `fromX()` and `toX()`.
- [ ] Test rows added to `identifiers` and `conversions`, with the expected value derived from the
      real-world definition rather than copied from `$factor`, and a comment naming that definition.
- [ ] Row added to the family's table in `docs/units.md`.
- [ ] README updated if the family list changed or the decision was surprising.
- [ ] `composer check` clean and coverage still at 100%.