# Unit conversions

[![Tests](https://github.com/timekingsoftware/unit-conversions/actions/workflows/tests.yml/badge.svg)](https://github.com/timekingsoftware/unit-conversions/actions/workflows/tests.yml)
[![Latest version](https://img.shields.io/packagist/v/timeking/unit-conversions)](https://packagist.org/packages/timeking/unit-conversions)
[![License](https://img.shields.io/packagist/l/timeking/unit-conversions)](LICENSE.md)

Small, immutable value objects for physical quantities: create one from a value plus a unit, convert
it to any other unit in the same family, do simple arithmetic with it, and format it for display.

```php
use TimeKing\UnitConversions\Length;

Length::fromMeters(1500)->toKilometers()->value;   // 1.5
Length::from(1500, 'm')->to('km')->format();       // "1.50 km"
```

Thirteen families ship with the package: `Area`, `Currency`, `Energy`, `Frequency`, `FuelEconomy`,
`Length`, `Mass`, `Power`, `Pressure`, `Speed`, `Temperature`, `Time` and `Volume`.
[`docs/units.md`](docs/units.md) lists every unit in them, with its magic methods, identifiers and symbol.

## Installation

```bash
composer require timeking/unit-conversions
```

Requires PHP 8.5 or later with the `intl` extension, and has no runtime dependencies. There is
nothing to register: inside a Laravel application (Laravel 13 or later) it picks up the locale set
through `Illuminate\Support\Number` on its own, and outside of one it formats with intl's default
locale.
Only [`Currency`](#currency) reaches the network, and only when a currency is actually converted,
which needs `allow_url_fopen`.

## Concepts

- A **family** is an abstract class such as `Length`, `Mass` or `Time`. It knows which units belong to
  it and which of them is the **base unit** (`Meter` for `Length`, `Second` for `Time`, …).
- A **unit** is a final class inside the family's namespace, e.g.
  `TimeKing\UnitConversions\Length\Kilometer`. An instance holds a single `float` in `$value`,
  expressed in that unit.
- Instances are **immutable**. Conversions and modifiers never change a value; they return a new
  instance, or the same one when there is nothing to change, as when converting a unit into its own
  unit.
- Conversions always go through the family's base unit, so any unit can convert to any other unit of
  the same family. Mixing families throws an exception.

## Creating a unit

Three equivalent styles, pick whatever reads best at the call site:

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Length\Kilometer;

Length::from(1500, 'm');        // Meter(1500) — identifier, useful for user input
Length::fromMeters(1500);       // Meter(1500) — magic method, IDE-completed

new Kilometer(1.5);             // Kilometer(1.5) — the value is already in that unit
```

Note the difference between calling `from()` on a family and on a concrete unit. On a family the unit
you name is what you get; on a concrete unit the value is converted into that class:

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Kilometer;

Length::from(1500, 'm')->value;      // 1500.0 — a Meter

Kilometer::from(1500, 'm')->value;   // 1.5    — converted into Kilometer
Kilometer::fromMeters(1500)->value;  // 1.5    — same thing
```

## Converting

```php
use TimeKing\UnitConversions\Mass;
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Temperature;

Mass::fromPounds(10)->toKilograms()->value;          // 4.535923700000001, a float (see Notes)
Mass::fromPounds(10)->to('kg')->value;               // the same
Temperature::fromCelsius(20)->toFahrenheit()->value; // 68.0

Length::fromKilometers(3)->toBaseUnit();             // Meter(3000.0)
```

`to()` accepts a shorthand identifier (`'kg'`), a long identifier (`'kilograms'`) or a fully qualified
class name (`Kilogram::class`). Identifiers are case-insensitive and their whitespace is normalized, so
`'KM'`, `' km '` and `'US  gal'` all resolve — surrounding whitespace is stripped and interior runs
collapse to the single space the multi-word identifiers are registered with.

The `toX()` / `fromX()` magic methods are the same thing with a nicer name: everything after `to`/`from`
is snake-cased and looked up as a long identifier (`toNauticalMiles()` → `nautical_miles`). Each family
declares all of them in its `@method` docblock, which is what your IDE and PHPStan read.

`units()` lists a family's units, keyed by their symbol, in the order [`docs/units.md`](docs/units.md)
lists them. A symbol is also an identifier, so it is what a unit picker can offer and send straight
back to `from()` or `to()`:

```php
use TimeKing\UnitConversions\Temperature;
use TimeKing\UnitConversions\Length;

Temperature::units();         // ['K' => Kelvin::class, '°F' => Fahrenheit::class, '°C' => Celsius::class]
array_keys(Length::units());  // ['km', 'hm', 'm', 'dm', 'cm', 'mm', 'μm', 'nm', 'mi', 'yd', 'ft', 'in', 'nmi']
```

To check a unit that came from user input, call `from()` and catch `InvalidUnitException` rather than
look the input up in that list: `from()` also takes the long identifiers, in any case.

## Arithmetic

`add()` and `subtract()` always return a result in the unit you called them on. A `Unit` argument is
converted first; a plain number is taken to already be in that unit.

```php
use TimeKing\UnitConversions\Time;
use TimeKing\UnitConversions\Length;

Time::fromMinutes(90)->add(Time::fromHours(1))->value;    // 150.0 (minutes)
Time::fromMinutes(90)->subtract(30)->value;               // 60.0  (minutes)

Length::fromKilometers(2)->add(Length::fromMeters(500))->value; // 2.5 (km)
Length::fromKilometers(2)->add(500)->value;                     // 502.0 (km)
```

For `Temperature` the operand is a **difference**, not a reading, because the scales have an offset:

```php
use TimeKing\UnitConversions\Temperature;

Temperature::fromCelsius(20)->add(new Fahrenheit(9))->value; // 25.0 (°C) — a 9 °F rise is 5 °C
```

`multiply()` and `divide()` scale a value by a plain number, in its own unit. Divided by another value
of the same family, `divide()` returns the plain ratio between the two instead:

```php
use TimeKing\UnitConversions\Currency;
use TimeKing\UnitConversions\Length;

Currency::fromEuro(2.5)->multiply(3)->value;                   // 7.5 (euro), no exchange rate needed
Length::fromKilometers(10)->divide(4)->value;                  // 2.5 (km)
Length::fromKilometers(10)->divide(Length::fromMeters(500));   // 20.0, a plain number
```

A ratio is taken in the family's base unit, as a comparison is, so it never depends on which units the
two values are in. For temperatures that means kelvin, the only scale in which one temperature can be
a multiple of another. Fuel economy divides by economy, so 5 l/100km is twice 10 l/100km. Dividing by
zero throws `DivisionByZeroError`.

`sum()` and `average()` combine any number of values, in the first one's unit:

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Temperature;

Length::sum(Length::fromKilometers(2), Length::fromMeters(500));            // Kilometer(2.5)
Temperature::average(Temperature::fromCelsius(20), new Fahrenheit(71.6));   // Celsius(21.0)
```

Unlike `add()`, they take every temperature as a reading, which is what makes an average right: 71.6 °F
is a reading of 22 °C, where `add()` would add it as a rise of 39.8 °C.

`round()` uses the unit's own precision unless you pass one, and rounds a tie away from zero, as
`format()` does. A value that rounds to zero comes out as a plain zero, never as -0:

```php
use TimeKing\UnitConversions\Mass;

Mass::fromPounds(10)->toKilograms()->round()->value;   // 4.54
Mass::fromPounds(10)->toKilograms()->round(4)->value;  // 4.5359
```

## Comparing

Any two values of the same family compare, whatever their units. As with `add()`, a plain number is
taken to be in the unit you called the method on.

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Mass;

Length::fromKilometers(1)->isEqualTo(Length::fromMeters(1000));   // true
Mass::fromPounds(50)->isGreaterThan(Mass::fromKilograms(20));      // true: 50 lb is 22.68 kg
Mass::fromKilograms(20)->isLessThanOrEqualTo(20);                  // true

// isGreaterThanOrEqualTo() and isLessThan() complete the set.
```

`compareTo()` returns -1, 0 or 1, which is what `usort()` needs to sort values in mixed units. `min()` and
`max()` return one of the values exactly as it was passed in, still in its own unit, and the first of
equal values wins:

```php
use TimeKing\UnitConversions\Mass;
use TimeKing\UnitConversions\Length;

usort($parcels, fn (Mass $a, Mass $b) => $a->compareTo($b));

Length::max(Length::fromMiles(1), Length::fromKilometers(1.5), Length::fromFeet(5000));   // Mile(1.0)
```

Floats pick up rounding in a conversion, so two values within a relative 1e-9 of each other count as
equal, and every comparison agrees with that: nothing is ever both equal and greater. Both sides are
compared in the family's base unit, so `$a->isGreaterThan($b)` always agrees with `$b->isLessThan($a)`.
Two families behave in ways worth knowing:

- `Temperature` compares readings, not differences, which is the opposite of `add()`: 0 °C is greater
  than 0 °F, and `Temperature::fromCelsius(31)->isGreaterThan(30)` means warmer than 30 °C.
- `FuelEconomy` compares economy, so using less fuel is greater: 5 l/100km is greater than 6 l/100km,
  and equal to 20 km/l. 0 l/100km is infinite economy, greater than any other and equal only to itself.

Comparing two currencies converts them, so it needs their rates like any conversion. Amounts in the
same currency compare, and divide, without one.

## Time and DateInterval

`Time` converts to and from PHP's own `DateInterval`, so a length of time can come out of `diff()` and
go into `DateTime::add()`:

```php
use TimeKing\UnitConversions\Time;
use TimeKing\UnitConversions\Time\Day;

$interval = new DateTimeImmutable('2026-01-01')->diff(new DateTimeImmutable('2026-03-01 12:00'));

Time::fromDateInterval($interval);   // Second(5140800.0)
Day::fromDateInterval($interval);    // Day(59.5), converted as from() converts on a unit

$date->add(Time::fromMinutes(90)->toDateInterval());
```

`toDateInterval()` fills in days, hours, minutes, seconds and microseconds, and a negative value gives
an inverted interval. A day counts as 86,400 seconds, as `Day` does, so a `diff()` across a change to or
from daylight saving time still counts its calendar day as 24 hours. A value that is not finite, or
longer than about 292,000 years, has more microseconds than an int holds and throws
`InvalidUnitException`.

A month or a year has no fixed length, so `fromDateInterval()` refuses an interval that counts them,
unless it came from `diff()`, which counts its days as well. It also refuses one made by
`DateInterval::createFromDateString()`, which keeps only its text. Both throw `InvalidUnitException`.

## Formatting

`format()` formats the value for the locale and appends the unit symbol by default. Without arguments,
it uses the unit's precision and the ambient locale: whatever `Illuminate\Support\Number` is currently
set to via `Number::useLocale()` or `Number::withLocale()` when that class is available, and intl's
default locale otherwise. Pass `locale:` explicitly when the output must not depend on an ambient
state, such as in tests.

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Temperature;

Length::fromMeters(1234.5)->format(locale: 'nl');                       // "1.234,50 m"
Length::fromMeters(1234.5)->format(locale: 'en');                       // "1,234.50 m"
Length::fromKilometers(1234.5)->format(symbol: false, precision: 0, locale: 'en'); // "1,235"
Temperature::fromCelsius(21.456)->format(locale: 'en');                 // "21.5 °C"

(string) Length::fromKilometers(7.25);   // "7.25" — raw value, no formatting, no symbol
```

`formatLong()` writes the unit's name instead of its symbol, in the locale's language and in the plural
the number takes, from the Unicode CLDR data that intl carries. It takes `precision:` and `locale:` as
`format()` does, and rounds the same way:

```php
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Temperature;
use TimeKing\UnitConversions\Currency;

Length::fromKilometers(1.5)->formatLong(locale: 'en');               // "1.50 kilometers"
Length::fromKilometers(1.5)->formatLong(locale: 'nl');               // "1,50 kilometer"
Length::fromKilometers(1)->formatLong(precision: 0, locale: 'en');   // "1 kilometer"
Temperature::fromCelsius(21.456)->formatLong(locale: 'de');          // "21,5 Grad Celsius"
Currency::fromEuro(1234.5)->formatLong(locale: 'en');                // "1,234.50 euros"
```

CLDR counts decimals in the plural, so `1.00` is "kilometers" in English. Three units have no name in
CLDR and keep their symbol: `LongTon`, `HorsepowerMetric` and the imperial `Pint`. The names come from
the ICU version PHP's intl is built against, so an older one may word a few of them differently.

## JSON and Eloquent

A unit turns into its value and its symbol in JSON. The symbol is also an identifier, so `from()`
reads the pair back:

```php
use TimeKing\UnitConversions\Length;

json_encode(Length::fromKilometers(1.5));   // {"value":1.5,"unit":"km"}

['value' => $value, 'unit' => $unit] = json_decode($json, true);
Length::from($value, $unit);                // Kilometer(1.5)
```

In a Laravel application, `Casts\AsUnit` stores a unit in a numeric column, always in the one unit you
name for it:

```php
use Illuminate\Database\Eloquent\Model;
use TimeKing\UnitConversions\Casts\AsUnit;
use TimeKing\UnitConversions\Mass\Kilogram;

class Parcel extends Model
{
    protected function casts(): array
    {
        return ['weight' => AsUnit::of(Kilogram::class)];
    }
}

$parcel->weight = Mass::fromPounds(10);   // stored as 4.5359237, in kilograms
$parcel->weight;                          // Kilogram(4.5359237)
$parcel->weight = 20;                     // a plain number is taken to be kilograms already
$parcel->toArray();                       // [..., 'weight' => ['value' => 20.0, 'unit' => 'kg']]

Parcel::where('weight', '>', 20)->get();  // still a plain number, so SQL can compare and sort it
```

Any numeric column works, such as `decimal` or `float`, and `null` stays `null`. In a `$casts` property,
where a method call is not allowed, write it as `AsUnit::class.':'.Kilogram::class`. A unit from another
family throws `IncompatibleUnitException`, and anything that is neither a unit nor a number throws
`TypeError`. The cast is only loaded by a model that uses it, so the package still needs nothing from
Laravel.

A currency column works the same way. Assigning an amount in another currency converts it at the rate
of the moment it is assigned, which is the pinned day or the latest rates.

## Currency

`Currency` behaves like every other family, with one difference: a rate is not a constant, so a
conversion only means something for a given day. It converts through the exchange rates published by
[Frankfurter](https://frankfurter.dev)'s v2 API, which blends the rates of several central banks and
carries more than 160 currencies.

Thirty-five of them are registered, with `UnitedStatesDollar` as the base unit: the euro, the 29
currencies the European Central Bank publishes a daily euro reference rate for, the new Taiwan
dollar, and four precious metals, `Gold`, `Silver`, `Platinum` and `Palladium`, each counted in troy
ounces as their ISO 4217 codes are. [`docs/units.md`](docs/units.md#currency) lists them, with how far
back each one's rates go. Adding another is [a small change](CONTRIBUTING.md#adding-a-currency).

```php
use TimeKing\UnitConversions\Currency;

Currency::fromEuro(100)->toUnitedStatesDollar();   // UnitedStatesDollar, at the latest published rates
Currency::from(100, 'eur')->to('jpy');             // JapaneseYen, converted through the dollar
```

Units are identified by their ISO 4217 code (`'eur'`) or their name, singular or plural (`'euro'`,
`'euros'`, `'united_states_dollars'`). The code doubles as the symbol, so `format()` gives
`"100.00 AUD"` rather than a `$` that could be read as any of six other dollars here.

`useDate()` pins conversions to the rates published for a particular day, and `withDate()` pins one
for the length of a callback only. Apart from them and the flush methods below, the value objects,
`to()`, `from()`, the magic methods and arithmetic all behave exactly as they do in the other families:

```php
use TimeKing\UnitConversions\Currency;

Currency::useDate('2020-03-13');                        // anything DateTimeImmutable parses
Currency::useDate(new DateTimeImmutable('2020-03-13')); // or a date object

Currency::fromEuro(100)->toUnitedStatesDollar()->round()->value;   // 111.82, at the rate for that day

Currency::useDate(null);   // back to the latest published rates

// Pinned inside the callback only; whatever was pinned before comes back, even if it throws.
Currency::withDate('2020-03-13', fn () => Currency::fromEuro(100)->toUnitedStatesDollar());
```

Rates are fetched over HTTPS the first time a currency is converted — one request per currency, asking
only for the one being converted — and then kept for the life of the process. The request goes through
`file_get_contents()`, so PHP's `allow_url_fopen` has to be on. When a request fails, the exception
message carries PHP's own reason, such as a 404 or that setting being off. A failed fetch is
remembered too. While the feed is down, only the first conversion of a currency waits for it, and the
rest fail at once with the same reason instead of each waiting out a timeout of their own.

```php
use TimeKing\UnitConversions\Currency;

Currency::flushRates();   // forget the rates fetched so far, and any fetches that failed
Currency::flushState();   // that, and back to the latest rates: the family as a fresh process has it
```

A long-running process such as Octane or a queue worker keeps this state from one request to the next,
so a day pinned with `useDate()` carries over, and the latest rates go stale. `withDate()` never leaves
a day behind; for the rest, flush the state as each request or job starts, in a service provider:

```php
use TimeKing\UnitConversions\Currency;

Event::listen(\Laravel\Octane\Events\RequestReceived::class, fn () => Currency::flushState());
Queue::before(fn () => Currency::flushState());
```

How far back a currency goes is its own — the feed carries a start date per code — and a day before
it throws. So does any other day the feed has no rate of its own for, rather than borrowing an earlier
day's. That includes today until its rates are published, so leave the day unpinned to convert at the
latest rates. Every registered currency is quoted on weekends and holidays from 2015 on, except
platinum and palladium, which are never quoted on a weekend. Before 2015 many were not, so an older
weekend or holiday may throw where the working day before it would not.

Pinning a day makes a conversion repeatable, but not permanent. The feed blends several sources and
can revise a past day's rate as it does, so the same day may convert slightly differently a year
later: 100 euro on 2020-03-13 was once 111.70 dollars. Store the converted amount when it has to stay
fixed, as on an invoice.

### Keeping rates between requests

Rates are held for the life of the process, which under PHP-FPM is a single request, so every request
that converts a currency fetches its rate again. `resolveRatesUsing()` puts a cache, or any other
source of rates, in front of the feed. The callback is given the currency's ISO code, the day as
`Y-m-d` or `latest`, and a closure that fetches the rate from the feed, and returns how much of the
currency one dollar buys. Set it once as the app boots, such as in a service provider:

```php
// Laravel
use TimeKing\UnitConversions\Currency;

Currency::resolveRatesUsing(fn (string $code, string $date, Closure $fetch) =>
    Cache::remember("exchange-rate.$code.$date", $date === 'latest' ? 3600 : 86400, $fetch));

// Any PSR-16 cache
Currency::resolveRatesUsing(function (string $code, string $date, Closure $fetch) use ($cache): float {
    $key = "exchange-rate.$code.$date";

    if (($rate = $cache->get($key)) === null) {
        $cache->set($key, $rate = $fetch(), $date === 'latest' ? 3600 : 86400);
    }

    return $rate;
});
```

The callback is asked once per currency and day in a process, which then holds the rate as before.
A numeric string is fine, as some caches hand a number back that way, but anything that is not a
finite number above zero throws `ExchangeRateException`. So does a fetch that fails, which leaves the cache
empty, and the process remembers the failure as it would without a callback.

`flushState()` leaves the callback in place, so an Octane worker keeps it from one request to the next,
and `fake()` bypasses it, so a test's rates never reach your cache. `resolveRatesUsing(null)` removes it.

### Testing code that converts currencies

`Currency::fake()` stands in for the feed, so a test converts at rates it chose and never reaches the
network. Rates are quoted the way the feed quotes them: how much of the currency one dollar buys.

```php
use TimeKing\UnitConversions\Currency;

Currency::fake([
    'EUR' => 0.9,                                        // $1 buys €0.90, on every day and at the latest rates
    'GBP' => ['2020-03-13' => 0.79, 'latest' => 0.75],   // only on the days listed, written as useDate() takes them
]);

Currency::fromEuro(9)->toUnitedStatesDollar()->value;   // 10.0
```

A currency or day the fake has no rate for throws `ExchangeRateException`, just as a real one without
a rate does, so leaving one out is how to test what your code does when a rate is missing.
`Currency::fake()` with no rates at all shuts the feed out entirely.

The fake records each currency and day a conversion asked for, and asserts on them:

```php
use TimeKing\UnitConversions\Currency;

Currency::assertFetched('EUR');                 // on any day
Currency::assertFetched('GBP', '2020-03-13');   // on a pinned day, or 'latest'
Currency::assertNotFetched('JPY');
Currency::assertNothingFetched();
```

The assertions are PHPUnit's, so they work under Pest as well. Like the rest of the family's state, the
fake is static and outlives the test that set it, so flush it after every test. Faking in `setUp()`
as well means no test can reach the network by accident. In your base `TestCase`, which Pest tests
extend too:

```php
use TimeKing\UnitConversions\Currency;

protected function setUp(): void
{
    parent::setUp();

    Currency::fake();
}

protected function tearDown(): void
{
    Currency::flushState();

    parent::tearDown();
}
```

## Exceptions

| Situation | Exception |
| --- | --- |
| Unknown identifier, e.g. `Length::from(1, 'parsec')` | `TimeKing\UnitConversions\Exceptions\InvalidUnitException` |
| A `DateInterval` without a fixed length, e.g. `Time::fromDateInterval(new DateInterval('P1M'))` | `TimeKing\UnitConversions\Exceptions\InvalidUnitException` |
| A `Time` a `DateInterval` cannot hold, e.g. `Time::fromSeconds(INF)->toDateInterval()` | `TimeKing\UnitConversions\Exceptions\InvalidUnitException` |
| Unit from another family, e.g. `Area::fromSquareMeters(1)->to(Meter::class)` | `TimeKing\UnitConversions\Exceptions\IncompatibleUnitException` |
| Unsupported magic method, e.g. `Length::fromMeters(1)->toParsecs()` | `BadMethodCallException` |
| No exchange rate for a currency and day, e.g. `Currency::withDate('1998-01-05', fn () => Currency::fromEuro(1)->toUnitedStatesDollar())`, a failed request, or no usable rate from `resolveRatesUsing()` | `TimeKing\UnitConversions\Exceptions\ExchangeRateException` |
| A day that cannot be parsed, e.g. `Currency::useDate('someday')` | `DateMalformedStringException` |

The package's own three exceptions all implement `TimeKing\UnitConversions\Exceptions\UnitConversionException`,
so one `catch` covers them. They also extend the standard exception for their kind of failure:
`InvalidUnitException` and `IncompatibleUnitException` are `InvalidArgumentException`s, a wrong
argument, and `ExchangeRateException` is a `RuntimeException`, a failure that depends on the day or
the network.

## Notes

- Identifiers are resolved **per family**, so the same shorthand can mean different things: `'m'` is a
  meter in `Length` but a minute in `Time`. Micro units accept both `µ` (micro sign) and `μ` (Greek mu).
- Identifiers are matched lowercased, so a family cannot carry two units whose symbols differ only in
  case. That is why `Frequency` has no millihertz (`mHz` would collide with `MHz`), `Pressure` no
  millipascal, `Energy` no millijoule, and `Power` no milliwatt.
- Where a unit exists in both the imperial and the US customary system, the plain name is the
  **imperial** one: `Gallon`, `Quart`, `Pint` and `FluidOunce` are imperial, `GallonUs`, `QuartUs`,
  `PintUs` and `FluidOunceUs` their US liquid counterparts (`'us gal'`, `'us pt'`, …). `Cup`,
  `Tablespoon` and `Teaspoon` have no imperial definition and are US customary, not the metric 250 /
  15 / 5 ml measures. `FuelEconomy` is the exception and predates the rule: `MilesPerGallon` is per US
  gallon, `MilesPerGallonImperial` per imperial gallon. They format as `mpg` and `mpg (imp)`, since no
  two units in a family can share a symbol.
- Values are plain floats, so ordinary floating-point rounding applies. Round or format at the point of
  display, not in intermediate steps.
- `Currency` units are named after the currency rather than its code — `UnitedStatesDollar`, not `Usd`
  — which keeps them consistent with the rest of the package, and codes would not extend to the rest
  of the feed anyway, since `Try` cannot be a class name in PHP. They accept both the singular and the
  plural name, using the plural English borrows along with the word where it has one (`'swedish_kronor'`,
  `'romanian_lei'`, `'brazilian_reais'`). Where English has no separate plural, the singular stands
  alone: `'japanese_yen'`, `'south_korean_won'` and `'south_african_rand'` stay as they are, like
  `'horsepower'` and `'hertz'`. A currency declares no factor at all — the family holds the
  conversion, because a rate is fetched rather than defined.
- Money is held in the same `float` as every other value, so `Currency` is for display-grade
  conversion. Amounts that have to balance belong in a minor-unit integer type, not here.

## Using it with an AI agent

The package ships an agent skill at `resources/boost/skills/unit-conversions/SKILL.md`. If your
project uses [Laravel Boost](https://github.com/laravel/boost), the skill is available to your agent
automatically. Just run `php artisan boost:install` to install it.

## Adding a unit

A unit is a final class in the family's namespace using `Concerns\SymmetricalUnit` with a `$factor`, a
`$symbol` and a `CLDR_UNIT`, registered in the family's `IDENTIFIERS` and `@method` docblock, covered by
a row in the family's `identifiers()` and `conversions()` providers, and listed in `docs/units.md`.

[CONTRIBUTING.md](CONTRIBUTING.md) has the full procedure for both a new unit and a new family — the
identifier rules, the naming conventions, how to derive test expectations that pin physical correctness,
and a checklist to run before opening a pull request.

## Development

```bash
composer install
composer check     # parallel-lint, pint --test, phpstan (level 10), phpunit
composer test      # phpunit only
composer coverage  # phpunit with coverage, failing below 100% of src/; needs a coverage driver
composer pint      # apply formatting
```

Tests run on plain PHPUnit. `tests/FamilyTestCase.php` declares the contract every family is held to,
so a family's test class only names the family, lists its rows, and adds whatever is specific to it.

CI runs the same steps and fails when line coverage of `src/` drops below 100%, so a new unit or code
path needs a test alongside it.