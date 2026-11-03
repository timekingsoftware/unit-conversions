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
- **Symbol** is what `format()` appends to the number, what a unit's JSON carries as its `unit`, and
  the key `units()` lists the unit under. It is always one of the unit's identifiers too, so `from()`
  reads that JSON back. `units()` lists a family's units in the order of its table here.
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

| Unit | Magic methods | Identifiers | Symbol | Rates since |
| --- | --- | --- | --- | --- |
| `UnitedStatesDollar` | `fromUnitedStatesDollar()`, `fromUnitedStatesDollars()` | `usd`, `united_states_dollar`, `united_states_dollars` | `USD` | no rate needed |
| `AustralianDollar` | `fromAustralianDollar()`, `fromAustralianDollars()` | `aud`, `australian_dollar`, `australian_dollars` | `AUD` | 1981-01-02 |
| `BrazilianReal` | `fromBrazilianReal()`, `fromBrazilianReais()` | `brl`, `brazilian_real`, `brazilian_reais` | `BRL` | 1994-07-01 |
| `CanadianDollar` | `fromCanadianDollar()`, `fromCanadianDollars()` | `cad`, `canadian_dollar`, `canadian_dollars` | `CAD` | 1953-05-11 |
| `SwissFranc` | `fromSwissFranc()`, `fromSwissFrancs()` | `chf`, `swiss_franc`, `swiss_francs` | `CHF` | 1949-12-21 |
| `ChineseYuan` | `fromChineseYuan()` | `cny`, `chinese_yuan` | `CNY` | 1981-01-02 |
| `CzechKoruna` | `fromCzechKoruna()`, `fromCzechKorunas()` | `czk`, `czech_koruna`, `czech_korunas` | `CZK` | 1991-01-01 |
| `DanishKrone` | `fromDanishKrone()`, `fromDanishKroner()` | `dkk`, `danish_krone`, `danish_kroner` | `DKK` | 1949-12-21 |
| `Euro` | `fromEuro()`, `fromEuros()` | `eur`, `euro`, `euros` | `EUR` | 1999-01-04 |
| `BritishPound` | `fromBritishPound()`, `fromBritishPounds()` | `gbp`, `british_pound`, `british_pounds` | `GBP` | 1949-12-21 |
| `HongKongDollar` | `fromHongKongDollar()`, `fromHongKongDollars()` | `hkd`, `hong_kong_dollar`, `hong_kong_dollars` | `HKD` | 1981-01-02 |
| `HungarianForint` | `fromHungarianForint()`, `fromHungarianForints()` | `huf`, `hungarian_forint`, `hungarian_forints` | `HUF` | 1994-03-31 |
| `IndonesianRupiah` | `fromIndonesianRupiah()` | `idr`, `indonesian_rupiah` | `IDR` | 1993-01-05 |
| `IsraeliNewShekel` | `fromIsraeliNewShekel()`, `fromIsraeliNewShekels()` | `ils`, `israeli_new_shekel`, `israeli_new_shekels` | `ILS` | 1996-04-11 |
| `IndianRupee` | `fromIndianRupee()`, `fromIndianRupees()` | `inr`, `indian_rupee`, `indian_rupees` | `INR` | 1994-03-01 |
| `IcelandicKrona` | `fromIcelandicKrona()`, `fromIcelandicKronur()` | `isk`, `icelandic_krona`, `icelandic_kronur` | `ISK` | 1981-01-02 |
| `JapaneseYen` | `fromJapaneseYen()` | `jpy`, `japanese_yen` | `JPY` | 1969-12-01 |
| `SouthKoreanWon` | `fromSouthKoreanWon()` | `krw`, `south_korean_won` | `KRW` | 1981-01-02 |
| `MexicanPeso` | `fromMexicanPeso()`, `fromMexicanPesos()` | `mxn`, `mexican_peso`, `mexican_pesos` | `MXN` | 1991-11-12 |
| `MalaysianRinggit` | `fromMalaysianRinggit()` | `myr`, `malaysian_ringgit` | `MYR` | 1988-01-08 |
| `NorwegianKrone` | `fromNorwegianKrone()`, `fromNorwegianKroner()` | `nok`, `norwegian_krone`, `norwegian_kroner` | `NOK` | 1949-12-21 |
| `NewZealandDollar` | `fromNewZealandDollar()`, `fromNewZealandDollars()` | `nzd`, `new_zealand_dollar`, `new_zealand_dollars` | `NZD` | 1990-05-02 |
| `PhilippinePeso` | `fromPhilippinePeso()`, `fromPhilippinePesos()` | `php`, `philippine_peso`, `philippine_pesos` | `PHP` | 1998-07-07 |
| `PolishZloty` | `fromPolishZloty()`, `fromPolishZlotys()` | `pln`, `polish_zloty`, `polish_zlotys` | `PLN` | 1995-01-03 |
| `RomanianLeu` | `fromRomanianLeu()`, `fromRomanianLei()` | `ron`, `romanian_leu`, `romanian_lei` | `RON` | 2005-07-01 |
| `SwedishKrona` | `fromSwedishKrona()`, `fromSwedishKronor()` | `sek`, `swedish_krona`, `swedish_kronor` | `SEK` | 1949-12-21 |
| `SingaporeDollar` | `fromSingaporeDollar()`, `fromSingaporeDollars()` | `sgd`, `singapore_dollar`, `singapore_dollars` | `SGD` | 1981-01-02 |
| `ThaiBaht` | `fromThaiBaht()` | `thb`, `thai_baht` | `THB` | 1990-12-31 |
| `TurkishLira` | `fromTurkishLira()`, `fromTurkishLiras()` | `try`, `turkish_lira`, `turkish_liras` | `TRY` | 1996-04-16 |
| `NewTaiwanDollar` | `fromNewTaiwanDollar()`, `fromNewTaiwanDollars()` | `twd`, `new_taiwan_dollar`, `new_taiwan_dollars` | `TWD` | 1981-01-02 |
| `Silver` | `fromSilver()` | `xag`, `silver` | `XAG` | 1999-01-06 |
| `Gold` | `fromGold()` | `xau`, `gold` | `XAU` | 1999-01-06 |
| `Palladium` | `fromPalladium()` | `xpd`, `palladium` | `XPD` | 2000-04-21 |
| `Platinum` | `fromPlatinum()` | `xpt`, `platinum` | `XPT` | 1999-01-06 |
| `SouthAfricanRand` | `fromSouthAfricanRand()` | `zar`, `south_african_rand` | `ZAR` | 1987-01-02 |

Rates are fetched when a currency is converted, as the [README](../README.md#currency) describes.
The package registers the euro, the 29 currencies the European Central Bank publishes a daily euro
reference rate for, the new Taiwan dollar, which is one of the most traded currencies outside that
set, and four precious metals. The feed carries more than 160, and
[adding another](../CONTRIBUTING.md#adding-a-currency) is a small change.

The metals are counted in troy ounces (31.1034768 g), as their ISO 4217 codes are, and format with
four decimals, since an ounce of gold is worth thousands of dollars. Per dollar, the feed would round
gold to two significant digits (0.00023 ounces), so the package asks for each metal's price in dollars
instead, which the feed gives in full. Gold, silver and platinum start a day after `/v2/currencies`
says they do, and in their early years skip even the odd weekday.

**Rates since** is the first day the feed quotes a currency in the unit its class stands for, as of
September 2026. None of these currencies has an end date. For most of them, the first day is where the
feed's history starts, and converting on an earlier day throws. Three go back further, but not in
the unit their class stands for, so do not pin an earlier day for them:

- `IcelandicKrona` goes back to 1980-01-02, but days before 1981-01-02 are quoted in old krónur, a
  hundred of which made one new króna.
- `PolishZloty` goes back to 1994-03-31, but days before 1995-01-03 are quoted in old złoty, ten
  thousand of which made one new złoty.
- `RomanianLeu` goes back to 1996-05-07, but days before 2005-07-01, when the new leu replaced the old
  one, are not quoted in new lei.

`TurkishLira` and `MexicanPeso` were redenominated too, in 2005 and 1993, but the feed quotes the days
before that in the new unit. To convert an amount in old lira or old pesos, divide it by a million or
by a thousand first.

A day with no rate of its own throws as well, rather than taking an earlier day's. From 2015 on, every
currency here is quoted every day, weekends and holidays included, except platinum and palladium,
which are never quoted on a weekend, so pinning a Saturday or Sunday throws for them. Before 2015,
many currencies skip weekends and holidays, so an older weekend or holiday may throw where the working
day before it would not.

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
| `MilesPerGallonImperial` | `fromMilesPerGallonImperial()` | `mpg (imp)`, `mpg imperial`, `miles_per_gallon_imperial` | `mpg (imp)` |

`MilesPerGallon` is per US gallon and formats as `mpg`, the way Americans write it.
`MilesPerGallonImperial` is per imperial gallon and formats as `mpg (imp)`, so the two never print the
same.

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
| `Minute` | `fromMinutes()` | `min`, `m`, `minutes` | `min` |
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
