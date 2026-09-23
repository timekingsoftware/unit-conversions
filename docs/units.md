# Units

Every unit the package ships, family by family. The [README](../README.md) explains how to use them;
this page lists the names each one goes by.

- **Unit** is the class, in its family's namespace: `Kilometer` is
  `TimeKing\UnitConversions\Length\Kilometer`, so `new Kilometer(3)` works once it is imported.
- **Magic methods** are called on the family, `Length::fromKilometers(3)`, and each one has a `to`
  counterpart on any unit of the family: `->toKilometers()`. Your IDE and PHPStan know them all.
- **Identifiers** are the strings `from()` and `to()` accept, so they are what to map user input onto:
  `Length::from(3, 'km')`, `->to('kilometers')`. They are case-insensitive and whitespace is
  normalized, so `'KM'` and `'US  gal'` both resolve. They are resolved per family, which is how `'m'`
  can be a meter in `Length` and a minute in `Time`. Micro units accept two characters that look
  alike: the micro sign `µ` and the Greek letter `μ`.
- **Symbol** is what `format()` appends to the number.
- **Base unit** is the unit that every conversion in the family goes through, and what
  `toBaseUnit()` returns.

A few units are missing on purpose, such as millihertz and milliwatt. The [README's notes](../README.md#notes)
explain why.

## Area

Base unit: `SquareMeter`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `SquareKilometer` | `fromSquareKilometers()` | `km2`, `square_kilometers` | `km2` |
| `Hectare` | `fromHectares()` | `ha`, `hectares` | `ha` |
| `SquareMeter` | `fromSquareMeters()` | `m2`, `square_meters` | `m2` |
| `SquareDecimeter` | `fromSquareDecimeters()` | `dm2`, `square_decimeters` | `dm2` |
| `SquareCentimeter` | `fromSquareCentimeters()` | `cm2`, `square_centimeters` | `cm2` |
| `SquareMillimeter` | `fromSquareMillimeters()` | `mm2`, `square_millimeters` | `mm2` |
| `SquareMile` | `fromSquareMiles()` | `mi2`, `square_miles` | `mi2` |
| `Acre` | `fromAcres()` | `ac`, `acres` | `ac` |
| `SquareYard` | `fromSquareYards()` | `yd2`, `square_yards` | `yd2` |
| `SquareFoot` | `fromSquareFeet()` | `ft2`, `square_feet` | `ft2` |
| `SquareInch` | `fromSquareInches()` | `in2`, `square_inches` | `in2` |

## Currency

Base unit: `UnitedStatesDollar`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `UnitedStatesDollar` | `fromUnitedStatesDollar()`, `fromUnitedStatesDollars()` | `usd`, `united_states_dollar`, `united_states_dollars` | `USD` |
| `AustralianDollar` | `fromAustralianDollar()`, `fromAustralianDollars()` | `aud`, `australian_dollar`, `australian_dollars` | `AUD` |
| `CanadianDollar` | `fromCanadianDollar()`, `fromCanadianDollars()` | `cad`, `canadian_dollar`, `canadian_dollars` | `CAD` |
| `SwissFranc` | `fromSwissFranc()`, `fromSwissFrancs()` | `chf`, `swiss_franc`, `swiss_francs` | `CHF` |
| `ChineseYuan` | `fromChineseYuan()` | `cny`, `chinese_yuan` | `CNY` |
| `Euro` | `fromEuro()`, `fromEuros()` | `eur`, `euro`, `euros` | `EUR` |
| `BritishPound` | `fromBritishPound()`, `fromBritishPounds()` | `gbp`, `british_pound`, `british_pounds` | `GBP` |
| `JapaneseYen` | `fromJapaneseYen()` | `jpy`, `japanese_yen` | `JPY` |

Rates are fetched when a currency is converted, as the [README](../README.md#currency) describes.
These are eight of the 165 currencies the feed carries, and
[adding another](../CONTRIBUTING.md#adding-a-currency) is a small change.

## Energy

Base unit: `Joule`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Megajoule` | `fromMegajoules()` | `mj`, `megajoules` | `MJ` |
| `Kilojoule` | `fromKilojoules()` | `kj`, `kilojoules` | `kJ` |
| `Joule` | `fromJoules()` | `j`, `joules` | `J` |
| `MegawattHour` | `fromMegawattHours()` | `mwh`, `megawatt_hours` | `MWh` |
| `KilowattHour` | `fromKilowattHours()` | `kwh`, `kilowatt_hours` | `kWh` |
| `WattHour` | `fromWattHours()` | `wh`, `watt_hours` | `Wh` |
| `Kilocalorie` | `fromKilocalories()` | `kcal`, `kilocalories` | `kcal` |
| `Calorie` | `fromCalories()` | `cal`, `calories` | `cal` |
| `BritishThermalUnit` | `fromBritishThermalUnits()` | `btu`, `british_thermal_units` | `BTU` |

`Calorie` is the thermochemical calorie of exactly 4.184 J. `Kilocalorie` is the kcal printed on
food labels.

## Frequency

Base unit: `Hertz`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Gigahertz` | `fromGigahertz()` | `ghz`, `gigahertz` | `GHz` |
| `Megahertz` | `fromMegahertz()` | `mhz`, `megahertz` | `MHz` |
| `Kilohertz` | `fromKilohertz()` | `khz`, `kilohertz` | `kHz` |
| `Hertz` | `fromHertz()` | `hz`, `hertz` | `Hz` |
| `RevolutionPerMinute` | `fromRevolutionsPerMinute()` | `rpm`, `revolutions_per_minute` | `rpm` |

## FuelEconomy

Base unit: `KilometerPerLiter`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `KilometerPerLiter` | `fromKilometersPerLiter()` | `km/l`, `kilometers_per_liter` | `km/l` |
| `LiterPerHundredKilometers` | `fromLitersPerHundredKilometers()` | `l/100km`, `liters_per_hundred_kilometers` | `l/100km` |
| `MilesPerGallon` | `fromMilesPerGallon()` | `mpg`, `miles_per_gallon` | `mpg` |
| `MilesPerGallonImperial` | `fromMilesPerGallonImperial()` | `mpg imperial`, `miles_per_gallon_imperial` | `mpg` |

`MilesPerGallon` is per US gallon and `MilesPerGallonImperial` is per imperial gallon. Both format as
`mpg`, so if a user could have either one in mind, show which it is.

## Length

Base unit: `Meter`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Kilometer` | `fromKilometers()` | `km`, `kilometers` | `km` |
| `Hectometer` | `fromHectometers()` | `hm`, `hectometers` | `hm` |
| `Meter` | `fromMeters()` | `m`, `meters` | `m` |
| `Decimeter` | `fromDecimeters()` | `dm`, `decimeters` | `dm` |
| `Centimeter` | `fromCentimeters()` | `cm`, `centimeters` | `cm` |
| `Millimeter` | `fromMillimeters()` | `mm`, `millimeters` | `mm` |
| `Micrometer` | `fromMicrometers()` | `µm`, `μm`, `micrometers` | `μm` |
| `Nanometer` | `fromNanometers()` | `nm`, `nanometers` | `nm` |
| `Mile` | `fromMiles()` | `mi`, `miles` | `mi` |
| `Yard` | `fromYards()` | `yd`, `yards` | `yd` |
| `Foot` | `fromFeet()` | `ft`, `feet` | `ft` |
| `Inch` | `fromInches()` | `in`, `inches` | `in` |
| `NauticalMile` | `fromNauticalMiles()` | `nmi`, `nautical_miles` | `nmi` |

## Mass

Base unit: `Gram`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Tonne` | `fromTonnes()` | `t`, `tonnes` | `t` |
| `Kilogram` | `fromKilograms()` | `kg`, `kilograms` | `kg` |
| `Gram` | `fromGrams()` | `g`, `grams` | `g` |
| `Milligram` | `fromMilligrams()` | `mg`, `milligrams` | `mg` |
| `Microgram` | `fromMicrograms()` | `µg`, `μg`, `mcg`, `micrograms` | `μg` |
| `Carat` | `fromCarats()` | `ct`, `carats` | `ct` |
| `LongTon` | `fromLongTons()` | `long tn`, `long_tons` | `long tn` |
| `ShortTon` | `fromShortTons()` | `short tn`, `short_tons` | `short tn` |
| `Stone` | `fromStones()` | `st`, `stones` | `st` |
| `Pound` | `fromPounds()` | `lb`, `pounds` | `lb` |
| `Ounce` | `fromOunces()` | `oz`, `ounces` | `oz` |
| `Grain` | `fromGrains()` | `gr`, `grains` | `gr` |

## Power

Base unit: `Watt`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Gigawatt` | `fromGigawatts()` | `gw`, `gigawatts` | `GW` |
| `Megawatt` | `fromMegawatts()` | `mw`, `megawatts` | `MW` |
| `Kilowatt` | `fromKilowatts()` | `kw`, `kilowatts` | `kW` |
| `Watt` | `fromWatts()` | `w`, `watts` | `W` |
| `Horsepower` | `fromHorsepower()` | `hp`, `horsepower` | `hp` |
| `HorsepowerMetric` | `fromHorsepowerMetric()` | `ps`, `horsepower_metric` | `PS` |

`Horsepower` is mechanical horsepower (about 745.7 W). `HorsepowerMetric` is the PS used in European
car specifications (735.49875 W).

## Pressure

Base unit: `Pascal`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Megapascal` | `fromMegapascals()` | `mpa`, `megapascals` | `MPa` |
| `Kilopascal` | `fromKilopascals()` | `kpa`, `kilopascals` | `kPa` |
| `Hectopascal` | `fromHectopascals()` | `hpa`, `hectopascals` | `hPa` |
| `Pascal` | `fromPascals()` | `pa`, `pascals` | `Pa` |
| `Bar` | `fromBars()` | `bar`, `bars` | `bar` |
| `Millibar` | `fromMillibars()` | `mbar`, `millibars` | `mbar` |
| `Atmosphere` | `fromAtmospheres()` | `atm`, `atmospheres` | `atm` |
| `MillimeterOfMercury` | `fromMillimetersOfMercury()` | `mmhg`, `torr`, `millimeters_of_mercury` | `mmHg` |
| `InchOfMercury` | `fromInchesOfMercury()` | `inhg`, `inches_of_mercury` | `inHg` |
| `PoundPerSquareInch` | `fromPoundsPerSquareInch()` | `psi`, `pounds_per_square_inch` | `psi` |

`torr` resolves to `MillimeterOfMercury`, since the two differ by only about one part in seven million.

## Speed

Base unit: `MeterPerSecond`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `MeterPerSecond` | `fromMetersPerSecond()` | `m/s`, `meters_per_second` | `m/s` |
| `KilometerPerHour` | `fromKilometersPerHour()` | `km/h`, `kilometers_per_hour` | `km/h` |
| `FootPerSecond` | `fromFeetPerSecond()` | `ft/s`, `feet_per_second` | `ft/s` |
| `MilePerHour` | `fromMilesPerHour()` | `mph`, `miles_per_hour` | `mph` |
| `Knot` | `fromKnots()` | `kn`, `knots` | `kn` |

## Temperature

Base unit: `Kelvin`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Kelvin` | `fromKelvin()` | `k`, `kelvin` | `K` |
| `Fahrenheit` | `fromFahrenheit()` | `°f`, `f`, `fahrenheit` | `°F` |
| `Celsius` | `fromCelsius()` | `°c`, `c`, `celsius` | `°C` |

When you `add()` or `subtract()` one temperature to or from another, the second one is treated as a
difference, not a reading. See [Arithmetic](../README.md#arithmetic).

## Time

Base unit: `Second`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `Week` | `fromWeeks()` | `w`, `weeks` | `w` |
| `Day` | `fromDays()` | `d`, `days` | `d` |
| `Hour` | `fromHours()` | `h`, `hours` | `h` |
| `Minute` | `fromMinutes()` | `m`, `minutes` | `m` |
| `Second` | `fromSeconds()` | `s`, `seconds` | `s` |
| `Millisecond` | `fromMilliseconds()` | `ms`, `milliseconds` | `ms` |
| `Microsecond` | `fromMicroseconds()` | `µs`, `μs`, `microseconds` | `μs` |

## Volume

Base unit: `CubicMeter`

| Unit | Magic methods | Identifiers | Symbol |
| --- | --- | --- | --- |
| `CubicMeter` | `fromCubicMeters()` | `m3`, `cubic_meters` | `m3` |
| `CubicDecimeter` | `fromCubicDecimeters()` | `dm3`, `cubic_decimeters` | `dm3` |
| `CubicCentimeter` | `fromCubicCentimeters()` | `cm3`, `cubic_centimeters` | `cm3` |
| `CubicMillimeter` | `fromCubicMillimeters()` | `mm3`, `cubic_millimeters` | `mm3` |
| `Hectoliter` | `fromHectoliters()` | `hl`, `hectoliters` | `hl` |
| `Liter` | `fromLiters()` | `l`, `liters` | `l` |
| `Deciliter` | `fromDeciliters()` | `dl`, `deciliters` | `dl` |
| `Centiliter` | `fromCentiliters()` | `cl`, `centiliters` | `cl` |
| `Milliliter` | `fromMilliliters()` | `ml`, `milliliters` | `ml` |
| `CubicYard` | `fromCubicYards()` | `yd3`, `cubic_yards` | `yd3` |
| `CubicFoot` | `fromCubicFeet()` | `ft3`, `cubic_feet` | `ft3` |
| `CubicInch` | `fromCubicInches()` | `in3`, `cubic_inches` | `in3` |
| `Barrel` | `fromBarrels()` | `bbl`, `barrels` | `bbl` |
| `Gallon` | `fromGallons()` | `gal`, `gallons` | `gal` |
| `GallonUs` | `fromUsGallons()` | `us gal`, `us_gallons` | `US gal` |
| `Quart` | `fromQuarts()` | `qt`, `quarts` | `qt` |
| `QuartUs` | `fromUsQuarts()` | `us qt`, `us_quarts` | `US qt` |
| `Pint` | `fromPints()` | `pt`, `pints` | `pt` |
| `PintUs` | `fromUsPints()` | `us pt`, `us_pints` | `US pt` |
| `Cup` | `fromCups()` | `cup`, `cups` | `cup` |
| `FluidOunce` | `fromFluidOunces()` | `fl oz`, `fluid_ounces` | `fl oz` |
| `FluidOunceUs` | `fromUsFluidOunces()` | `us fl oz`, `us_fluid_ounces` | `US fl oz` |
| `Tablespoon` | `fromTablespoons()` | `tbsp`, `tablespoons` | `tbsp` |
| `Teaspoon` | `fromTeaspoons()` | `tsp`, `teaspoons` | `tsp` |

Where a unit exists as both an imperial and a US measure, the plain name is the imperial one:
`Gallon`, `Quart`, `Pint` and `FluidOunce` are imperial, and the classes ending in `Us` are the US
liquid measures. `Cup`, `Tablespoon` and `Teaspoon` are US customary measures, not the metric 250,
15 and 5 ml ones. `Barrel` is the 42-US-gallon oil barrel.
