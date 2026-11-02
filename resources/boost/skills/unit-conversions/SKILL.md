---
name: unit-conversions
description: Converting, formatting and doing arithmetic with physical quantities using the timeking/unit-conversions package — length, mass, temperature, volume, area, speed, pressure, energy, power, time, frequency, fuel economy and currency. Use whenever code creates or converts a unit of measurement or a currency amount, formats one for display, or references a TimeKing\UnitConversions class.
---

# timeking/unit-conversions

Immutable value objects for physical quantities. The full API is in
`vendor/timeking/unit-conversions/README.md`, and every unit with its magic methods, identifiers and
symbol is in `vendor/timeking/unit-conversions/docs/units.md` — read that when you need a specific
unit. This file is the part that is easy to get wrong.

## The model

Three levels: `Unit` (abstract) → family (`Length`, abstract) → unit (`Meter`, final). An
instance holds one `readonly float $value`, expressed in its own unit, and is immutable. Conversions
and modifiers never change it: they return a new instance, or the same one when converting a unit
into its own unit.

Thirteen families: `Area`, `Currency`, `Energy`, `Frequency`, `FuelEconomy`, `Length`, `Mass`,
`Power`, `Pressure`, `Speed`, `Temperature`, `Time`, `Volume`.

Conversion always routes through the family's base unit, so any unit reaches any other in the
same family. Crossing families throws.

## Creating and converting

```php
use TimeKing\UnitConversions\Length;

Length::fromMeters(1500);      // Meter(1500.0) — magic method, IDE-completed; prefer this
Length::from(1500, 'm');       // Meter(1500.0) — identifier, for user input
Length::parse('1.5 km', 'en'); // Kilometer(1.5) — number and unit in one string, as typed or as format() wrote it
new Kilometer(1.5);            // the value is already in that unit

Length::fromMeters(1500)->toKilometers()->value;   // 1.5
Length::fromMeters(1500)->to('km')->value;         // 1.5
Length::fromKilometers(3)->toBaseUnit();           // Meter(3000.0)
```

`to()` and `from()` accept a short identifier (`'kg'`), a long one (`'kilograms'`) or a fully
qualified unit class. `toX()`/`fromX()` snake-case everything after the prefix and look that up,
so `toNauticalMiles()` resolves `nautical_miles`.

`parse()` reads the number the way the locale writes it (`'1.234,5 m'` in `'nl'`), and without a
locale in the ambient one, as `format()` writes it. The unit is any identifier `from()` takes. Text that
is not a number followed by a unit of the family throws `InvalidUnitException`, so it is the one call
to make on a free-text field, rather than splitting the string yourself.

`Length::units()` lists the family's unit classes keyed by symbol (`['km' => Kilometer::class, ...]`),
in the order `docs/units.md` lists them. Build a unit picker from it rather than a hardcoded list: a
symbol is also an identifier, so the chosen one goes straight back into `from()`. To validate a unit
from user input, call `from()` and catch `InvalidUnitException`, which accepts more than the symbols.

## Traps

**Call `from()` on the family, not on a unit.** The receiver changes the meaning: on a family you
get the unit you named, on a concrete unit the value is converted into that class.

```php
Length::from(1500, 'm')->value;      // 1500.0 — a Meter
Kilometer::from(1500, 'm')->value;   // 1.5    — converted into Kilometer
```

Both work, but the `@method` docblocks that give static analysis its return types describe the
family receiver only. `Kilometer::fromMeters(1500)` really returns `Kilometer(1.5)` while
PHPStan types it `Meter`, so prefer `Length::fromMeters(1500)->toKilometers()`.

**Identifiers are resolved per family.** `'m'` is a meter in `Length` and a minute in `Time`.
They are case-insensitive and their whitespace is normalized, so `'US  gal'` and `' KM '` both
resolve. An unknown one throws — do not invent an identifier, check `docs/units.md` for what is
registered. Non-ASCII symbols such as `'µm'` work through
`from()`/`to()` but have no magic method.

**Arithmetic answers in the receiver's unit.** A `Unit` operand is converted first; a bare number
is taken to already be in that unit.

```php
Time::fromMinutes(90)->add(Time::fromHours(1))->value;  // 150.0 minutes
Time::fromMinutes(90)->add(30)->value;                  // 120.0 minutes
```

For `Temperature`, a `Unit` operand is a **difference, not a reading**, because the scales have an
offset: `Temperature::fromCelsius(20)->add(new Fahrenheit(9))` is 25 °C, a 5 °C rise.

**Scale with `multiply()`/`divide()`, and total with `sum()`/`average()`.** Don't reach into `->value`
for these. `multiply(3)` and `divide(4)` keep the receiver's unit, and dividing by zero throws
`DivisionByZeroError`. `divide()` given a unit of the same family returns a plain `float` ratio instead
(`Length::fromKilometers(10)->divide(Length::fromMeters(500))` is `20.0`). That ratio is taken in the
base unit, so temperatures divide in kelvin and fuel economy by economy. `Length::sum(...)` and
`Length::average(...)` answer in the first value's unit, and unlike `add()` they take temperatures as
readings, so an average of mixed scales comes out right.

**Compare with the methods, never with `->value`.** Values in different units are different
numbers, and even the same quantity picks up float rounding in a conversion.
`isEqualTo()`, `isGreaterThan()`, `isGreaterThanOrEqualTo()`, `isLessThan()` and
`isLessThanOrEqualTo()` take a unit of the same family, or a bare number in the receiver's unit.
`compareTo()` returns -1/0/1 for `usort()`, and `Length::max(...)`/`Length::min(...)` return one of
the arguments unchanged. Values within a relative 1e-9 of each other are equal. Unlike `add()`,
temperatures compare as readings (0 °C is greater than 0 °F). `FuelEconomy` compares economy, so
5 l/100km is *greater* than 6 l/100km, and 0 l/100km (infinite economy) is greater than any other.

**`Time` converts to and from `DateInterval`; don't add up its fields yourself.**
`Time::fromDateInterval($a->diff($b))` and `$date->add(Time::fromHours(36)->toDateInterval())`. A day
counts as 86,400 seconds, so a `diff()` across a daylight saving change counts its calendar day as 24
hours. An interval in months or years throws `InvalidUnitException` unless it came from `diff()`, and so
does any made by `DateInterval::createFromDateString()`. For text such as `'15 minutes'`, use
`Time::parse()`.

**Imperial wins the plain name.** `Gallon`, `Quart`, `Pint` and `FluidOunce` are imperial;
`GallonUs`, `QuartUs`, `PintUs` and `FluidOunceUs` are the US liquid ones. `Cup`, `Tablespoon` and
`Teaspoon` are US customary, not the metric 250 / 15 / 5 ml measures. `FuelEconomy` predates the
rule and inverts it: its `MilesPerGallon` is per **US** gallon, `MilesPerGallonImperial` per
imperial gallon.

**Some units are deliberately absent.** Identifiers are matched lowercased, so a family cannot
hold two units whose symbols differ only in case: there is no millihertz, millipascal, millijoule
or milliwatt (`mHz`/`MHz`, `mPa`/`MPa`, `mJ`/`MJ`, `mW`/`MW`).

**Values are plain floats.** Ordinary floating-point rounding applies. Round or format at the
point of display, never in an intermediate step.

**`Currency` fetches its rates.** It is the only family that reaches the network: the first
conversion of a currency requests its rate from api.frankfurter.dev over HTTPS, through
`file_get_contents()` (so `allow_url_fopen` must be on), and the rate is then held for the life of
the process. A failed fetch is held too, so an outage costs one timeout rather than one per
conversion, and `flushRates()` forgets both. Thirty-five currencies are registered, with
`UnitedStatesDollar` as the base unit: the euro, the 29 currencies with an ECB euro reference rate,
the new Taiwan dollar, and four precious metals (`Gold`, `Silver`, `Platinum`, `Palladium`, identified
as `'xau'`/`'gold'` and so on). A metal is counted in **troy ounces**, not grams or kilograms, and
formats with four decimals. `docs/units.md` lists them. They are named after the currency rather than
its code (`SwedishKrona`, not `Sek`), and identified by the ISO 4217 code (`'sek'`) or the name in
either number (`'swedish_krona'`, `'swedish_kronor'`). Yen, yuan, won, baht, rand, ringgit and rupiah
have no separate plural. A failed request or a day with no published rate throws
`Exceptions\ExchangeRateException`.

```php
Currency::fromEuro(100)->toUnitedStatesDollar();  // at the latest published rates
Currency::useDate('2020-03-13');                  // pin every conversion to one day
Currency::useDate(null);                          // back to the latest
Currency::withDate('2020-03-13', fn () => ...);   // pin a day for one callback only
Currency::flushRates();                           // drop what has been fetched, and failed
Currency::flushState();                           // both: back to latest, nothing fetched
```

That state is static, so under Octane or a queue worker it outlives the request or job. Prefer
`withDate()` to `useDate()` there, and call `Currency::flushState()` as each request or job starts.

Under PHP-FPM the process is one request, so every request fetches again. Put a cache in front of the
feed once, where the app boots, with `resolveRatesUsing()`. The callback gets the ISO code, the day
(`Y-m-d` or `latest`) and a closure that fetches from the feed, and returns the rate per dollar. It
needs no Laravel; any cache works, and a numeric string back from one is fine:

```php
Currency::resolveRatesUsing(fn (string $code, string $date, Closure $fetch) =>
    Cache::remember("exchange-rate.$code.$date", $date === 'latest' ? 3600 : 86400, $fetch));
```

`flushState()` keeps the callback, `fake()` bypasses it, and `resolveRatesUsing(null)` removes it.

**In tests, fake the rates; never let a test reach the network.** `Currency::fake()` takes how much
of each currency one dollar buys, as one rate for every day or rates by day (in any form `useDate()`
reads) and `latest`. A
currency or day it has no rate for throws `Exceptions\ExchangeRateException`, which is also how to
test the handling of a missing rate. The fake is static like the rest, so the project's base
`TestCase` should call `Currency::flushState()` in `tearDown()`.

```php
Currency::fake(['EUR' => 0.9, 'GBP' => ['2020-03-13' => 0.79, 'latest' => 0.75]]);
Currency::fromEuro(9)->toUnitedStatesDollar()->value;   // 10.0

Currency::assertFetched('EUR');                 // on any day
Currency::assertFetched('GBP', '2020-03-13');   // on a pinned day, or 'latest'
Currency::assertNotFetched('JPY');
Currency::assertNothingFetched();
```

Rates come from api.frankfurter.dev's v2 API, which blends several central banks and carries more
than 160 currencies. How far back each one goes differs — the Rates since column in `docs/units.md` —
and a day before that throws. So does a day with no rate of its own: today until its rates are
published (leave the day unpinned for the latest rates instead), many weekends and holidays before
2015, and every weekend for platinum and palladium. Before 1981 for `IcelandicKrona`, 1995 for
`PolishZloty` and mid-2005 for `RomanianLeu`, the feed quotes the currency those replaced, so never
pin a day that early for them. The feed can also revise a past day's rate, so a pinned day is
repeatable but not permanent: store the converted amount where it must stay fixed, such as on an
invoice, rather than converting again later. Never quote a `Currency` conversion as a real-time or dealable rate,
and never use it for amounts that have to balance — the value is the same `float` as everywhere
else in the package.

## JSON and Eloquent

A unit's JSON is its value and symbol, and `from()` reads that back:
`json_encode(Length::fromKilometers(1.5))` is `{"value":1.5,"unit":"km"}`.

To store a unit on an Eloquent model, use `Casts\AsUnit`, which holds it in a numeric column in the one
unit it names. Do not store the JSON, and do not hand-roll accessors:

```php
protected function casts(): array
{
    return ['weight' => AsUnit::of(Kilogram::class)];   // in a $casts property: AsUnit::class.':'.Kilogram::class
}

$parcel->weight = Mass::fromPounds(10);   // stored in kilograms; reads back as a Kilogram
$parcel->weight = 20;                     // a bare number is already in the column's unit
Parcel::where('weight', '>', 20);         // the column stays a plain number SQL can compare
```

A unit from another family throws `Exceptions\IncompatibleUnitException`, and a value that is neither a
unit nor a number throws `TypeError`. Assigning a currency other than the column's converts it at the
rate of the moment it is assigned.

## Formatting

`format()` is locale-aware and appends the unit symbol by default. The default locale is ambient
— in a Laravel application, whatever `Illuminate\Support\Number` is set to via `Number::useLocale()`,
which is `'en'` until changed. Pass `locale:` explicitly anywhere the output is asserted, such as in
a test.

```php
Length::fromMeters(1234.5)->format(locale: 'en');                 // "1,234.50 m"
Length::fromMeters(1234.5)->format(symbol: false, locale: 'nl');  // "1.234,50"
(string) Length::fromKilometers(7.25);                            // "7.25" — raw, no symbol
```

For the unit's name instead of its symbol, in the locale's language and plural, use `formatLong()`,
which takes the same `precision:` and `locale:`. Don't build unit names from a translation file:

```php
Length::fromKilometers(1.5)->formatLong(locale: 'en');   // "1.50 kilometers"
Length::fromKilometers(1.5)->formatLong(locale: 'nl');   // "1,50 kilometer"
Currency::fromEuro(10)->formatLong(locale: 'en');        // "10.00 euros" — needs no exchange rate
```

`LongTon`, `HorsepowerMetric` and the imperial `Pint` have no CLDR name, and keep their symbol.

`round()` uses the unit's own precision unless you pass one. Both it and `format()` round a tie away
from zero, so at precision 0 `2.5` formats as `"3"` and rounds to `3.0`, and neither leaves a
minus sign on a value that rounds to zero.

## Exceptions

| Situation | Exception |
| --- | --- |
| Unknown identifier, or a class that is not a concrete unit | `Exceptions\InvalidUnitException` |
| Text `parse()` cannot read as a number followed by a unit | `Exceptions\InvalidUnitException` |
| A `DateInterval` in months or years, or from `createFromDateString()`, given to `Time::fromDateInterval()` | `Exceptions\InvalidUnitException` |
| A unit from another family | `Exceptions\IncompatibleUnitException` |
| `toX()`/`fromX()` naming no registered identifier | `BadMethodCallException` |
| A non-numeric value passed to `fromX()` | `TypeError` |
| No exchange rate for a currency and day, a failed request (the message says why), or no usable rate from `resolveRatesUsing()` | `Exceptions\ExchangeRateException` |
| A day `useDate()` or `withDate()` cannot parse | `DateMalformedStringException` |

The package's own three exceptions implement `Exceptions\UnitConversionException`, so catch that to
handle them all. The two unit exceptions are also `InvalidArgumentException`s, and
`ExchangeRateException` a `RuntimeException`.
