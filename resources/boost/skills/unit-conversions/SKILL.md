---
name: unit-conversions
description: Converting, formatting and doing arithmetic with physical quantities using the timeking/unit-conversions package — length, mass, temperature, volume, area, speed, pressure, energy, power, time, frequency and fuel economy. Use whenever code creates or converts a unit of measurement, formats one for display, or references a TimeKing\UnitConversions class.
---

# timeking/unit-conversions

Immutable value objects for physical quantities. The full API, the identifier tables and the
per-family notes are in `vendor/timeking/unit-conversions/README.md` — read it when you need a
specific unit. This file is the part that is easy to get wrong.

## The model

Three levels: `Unit` (abstract) → family (`Length`, abstract) → unit (`Meter`, final). An
instance holds one `readonly float $value`, expressed in its own unit, and is immutable: every
conversion and every modifier returns a new instance.

Twelve families: `Area`, `Energy`, `Frequency`, `FuelEconomy`, `Length`, `Mass`, `Power`,
`Pressure`, `Speed`, `Temperature`, `Time`, `Volume`.

Conversion always routes through the family's base unit, so any unit reaches any other in the
same family. Crossing families throws.

## Creating and converting

```php
use TimeKing\UnitConversions\Length;

Length::fromMeters(1500);      // Meter(1500.0) — magic method, IDE-completed; prefer this
Length::from(1500, 'm');       // Meter(1500.0) — identifier, for user input
new Kilometer(1.5);            // the value is already in that unit

Length::fromMeters(1500)->toKilometers()->value;   // 1.5
Length::fromMeters(1500)->to('km')->value;         // 1.5
Length::fromKilometers(3)->toBaseUnit();           // Meter(3000.0)
```

`to()` and `from()` accept a short identifier (`'kg'`), a long one (`'kilograms'`) or a fully
qualified unit class. `toX()`/`fromX()` snake-case everything after the prefix and look that up,
so `toNauticalMiles()` resolves `nautical_miles`.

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
resolve. An unknown one throws — do not invent an identifier, check the family's
`classFromIdentifier()` for what is registered. Non-ASCII symbols such as `'µm'` work through
`from()`/`to()` but have no magic method.

**Arithmetic answers in the receiver's unit.** A `Unit` operand is converted first; a bare number
is taken to already be in that unit.

```php
Time::fromMinutes(90)->add(Time::fromHours(1))->value;  // 150.0 minutes
Time::fromMinutes(90)->add(30)->value;                  // 120.0 minutes
```

For `Temperature`, a `Unit` operand is a **difference, not a reading**, because the scales have an
offset: `Temperature::fromCelsius(20)->add(new Fahrenheit(9))` is 25 °C, a 5 °C rise.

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

`round()` uses the unit's own precision unless you pass one. It does not agree with `format()` on
ties: at precision 0, `2.5` formats as `"2"` (half to even) but rounds to `3.0` (half up).

## Exceptions

| Situation | Exception |
| --- | --- |
| Unknown identifier, or a class that is not a concrete unit | `Exceptions\InvalidUnitException` |
| A unit from another family | `Exceptions\IncompatibleUnitException` |
| `toX()`/`fromX()` naming no registered identifier | `BadMethodCallException` |
| A non-numeric value passed to `fromX()` | `TypeError` |
