<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Volume\Centiliter;
use TimeKing\UnitConversions\Volume\CubicCentimeter;
use TimeKing\UnitConversions\Volume\CubicDecimeter;
use TimeKing\UnitConversions\Volume\CubicFoot;
use TimeKing\UnitConversions\Volume\CubicInch;
use TimeKing\UnitConversions\Volume\CubicMeter;
use TimeKing\UnitConversions\Volume\Deciliter;
use TimeKing\UnitConversions\Volume\Gallon;
use TimeKing\UnitConversions\Volume\Liter;
use TimeKing\UnitConversions\Volume\Milliliter;

/**
 * @method static Volume from(float|int $value, string $unit)
 * @method static CubicMeter fromCubicMeters(float|int $value)
 * @method static CubicCentimeter fromCubicCentimeters(float|int $value)
 * @method static CubicDecimeter fromCubicDecimeters(float|int $value)
 * @method static Milliliter fromMilliliters(float|int $value)
 * @method static Centiliter fromCentiliters(float|int $value)
 * @method static Deciliter fromDeciliters(float|int $value)
 * @method static Liter fromLiters(float|int $value)
 * @method static CubicFoot fromCubicFeet(float|int $value)
 * @method static CubicInch fromCubicInches(float|int $value)
 * @method static Gallon fromGallons(float|int $value)
 * @method Volume to(string $unit)
 * @method CubicMeter toCubicMeters()
 * @method CubicCentimeter toCubicCentimeters()
 * @method CubicDecimeter toCubicDecimeters()
 * @method Milliliter toMilliliters()
 * @method Centiliter toCentiliters()
 * @method Deciliter toDeciliters()
 * @method Liter toLiters()
 * @method CubicFoot toCubicFeet()
 * @method CubicInch toCubicInches()
 * @method Gallon toGallons()
 */
abstract class Volume extends Unit
{
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = CubicMeter::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'm3', 'cubic_meters' => CubicMeter::class,
            'cm3', 'cubic_centimeters' => CubicCentimeter::class,
            'dm3', 'cubic_decimeters' => CubicDecimeter::class,
            'ml', 'milliliters' => Milliliter::class,
            'cl', 'centiliters' => Centiliter::class,
            'dl', 'deciliters' => Deciliter::class,
            'l', 'liters' => Liter::class,
            'ft3', 'cubic_feet' => CubicFoot::class,
            'in3', 'cubic_inches' => CubicInch::class,
            'gal', 'gallons' => Gallon::class,
            default => null,
        };
    }
}
