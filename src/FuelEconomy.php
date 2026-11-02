<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\FuelEconomy\KilometerPerLiter;
use TimeKing\UnitConversions\FuelEconomy\LiterPerHundredKilometers;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallon;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallonImperial;

/**
 * @method static FuelEconomy from(float|int $value, string $unit)
 * @method static FuelEconomy parse(string $value, ?string $locale = null)
 * @method static KilometerPerLiter fromKilometersPerLiter(float|int $value)
 * @method static LiterPerHundredKilometers fromLitersPerHundredKilometers(float|int $value)
 * @method static MilesPerGallon fromMilesPerGallon(float|int $value)
 * @method static MilesPerGallonImperial fromMilesPerGallonImperial(float|int $value)
 * @method FuelEconomy to(string $unit)
 * @method KilometerPerLiter toKilometersPerLiter()
 * @method LiterPerHundredKilometers toLitersPerHundredKilometers()
 * @method MilesPerGallon toMilesPerGallon()
 * @method MilesPerGallonImperial toMilesPerGallonImperial()
 */
abstract class FuelEconomy extends Unit
{
    protected const array IDENTIFIERS = [
        KilometerPerLiter::class => ['km/l', 'kilometers_per_liter'],
        LiterPerHundredKilometers::class => ['l/100km', 'liters_per_hundred_kilometers'],
        MilesPerGallon::class => ['mpg', 'miles_per_gallon'],
        MilesPerGallonImperial::class => ['mpg (imp)', 'mpg imperial', 'miles_per_gallon_imperial'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = KilometerPerLiter::class;
}
