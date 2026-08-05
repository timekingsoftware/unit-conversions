<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Volume\Barrel;
use TimeKing\UnitConversions\Volume\Centiliter;
use TimeKing\UnitConversions\Volume\CubicCentimeter;
use TimeKing\UnitConversions\Volume\CubicDecimeter;
use TimeKing\UnitConversions\Volume\CubicFoot;
use TimeKing\UnitConversions\Volume\CubicInch;
use TimeKing\UnitConversions\Volume\CubicMeter;
use TimeKing\UnitConversions\Volume\CubicMillimeter;
use TimeKing\UnitConversions\Volume\CubicYard;
use TimeKing\UnitConversions\Volume\Cup;
use TimeKing\UnitConversions\Volume\Deciliter;
use TimeKing\UnitConversions\Volume\FluidOunce;
use TimeKing\UnitConversions\Volume\FluidOunceUs;
use TimeKing\UnitConversions\Volume\Gallon;
use TimeKing\UnitConversions\Volume\GallonUs;
use TimeKing\UnitConversions\Volume\Hectoliter;
use TimeKing\UnitConversions\Volume\Liter;
use TimeKing\UnitConversions\Volume\Milliliter;
use TimeKing\UnitConversions\Volume\Pint;
use TimeKing\UnitConversions\Volume\PintUs;
use TimeKing\UnitConversions\Volume\Quart;
use TimeKing\UnitConversions\Volume\QuartUs;
use TimeKing\UnitConversions\Volume\Tablespoon;
use TimeKing\UnitConversions\Volume\Teaspoon;

/**
 * Units that exist in both systems are imperial unless their name says otherwise:
 * Gallon, Pint, Quart, and FluidOunce are the imperial ones, GallonUs, PintUs,
 * QuartUs, and FluidOunceUs the US liquid ones. Cup, Tablespoon, and Teaspoon have
 * no imperial definition and are US customary.
 *
 * @method static Volume from(float|int $value, string $unit)
 * @method static CubicMeter fromCubicMeters(float|int $value)
 * @method static CubicDecimeter fromCubicDecimeters(float|int $value)
 * @method static CubicCentimeter fromCubicCentimeters(float|int $value)
 * @method static CubicMillimeter fromCubicMillimeters(float|int $value)
 * @method static Hectoliter fromHectoliters(float|int $value)
 * @method static Liter fromLiters(float|int $value)
 * @method static Deciliter fromDeciliters(float|int $value)
 * @method static Centiliter fromCentiliters(float|int $value)
 * @method static Milliliter fromMilliliters(float|int $value)
 * @method static CubicYard fromCubicYards(float|int $value)
 * @method static CubicFoot fromCubicFeet(float|int $value)
 * @method static CubicInch fromCubicInches(float|int $value)
 * @method static Barrel fromBarrels(float|int $value)
 * @method static Gallon fromGallons(float|int $value)
 * @method static GallonUs fromUsGallons(float|int $value)
 * @method static Quart fromQuarts(float|int $value)
 * @method static QuartUs fromUsQuarts(float|int $value)
 * @method static Pint fromPints(float|int $value)
 * @method static PintUs fromUsPints(float|int $value)
 * @method static Cup fromCups(float|int $value)
 * @method static FluidOunce fromFluidOunces(float|int $value)
 * @method static FluidOunceUs fromUsFluidOunces(float|int $value)
 * @method static Tablespoon fromTablespoons(float|int $value)
 * @method static Teaspoon fromTeaspoons(float|int $value)
 * @method Volume to(string $unit)
 * @method CubicMeter toCubicMeters()
 * @method CubicDecimeter toCubicDecimeters()
 * @method CubicCentimeter toCubicCentimeters()
 * @method CubicMillimeter toCubicMillimeters()
 * @method Hectoliter toHectoliters()
 * @method Liter toLiters()
 * @method Deciliter toDeciliters()
 * @method Centiliter toCentiliters()
 * @method Milliliter toMilliliters()
 * @method CubicYard toCubicYards()
 * @method CubicFoot toCubicFeet()
 * @method CubicInch toCubicInches()
 * @method Barrel toBarrels()
 * @method Gallon toGallons()
 * @method GallonUs toUsGallons()
 * @method Quart toQuarts()
 * @method QuartUs toUsQuarts()
 * @method Pint toPints()
 * @method PintUs toUsPints()
 * @method Cup toCups()
 * @method FluidOunce toFluidOunces()
 * @method FluidOunceUs toUsFluidOunces()
 * @method Tablespoon toTablespoons()
 * @method Teaspoon toTeaspoons()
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
            'dm3', 'cubic_decimeters' => CubicDecimeter::class,
            'cm3', 'cubic_centimeters' => CubicCentimeter::class,
            'mm3', 'cubic_millimeters' => CubicMillimeter::class,
            'hl', 'hectoliters' => Hectoliter::class,
            'l', 'liters' => Liter::class,
            'dl', 'deciliters' => Deciliter::class,
            'cl', 'centiliters' => Centiliter::class,
            'ml', 'milliliters' => Milliliter::class,
            'yd3', 'cubic_yards' => CubicYard::class,
            'ft3', 'cubic_feet' => CubicFoot::class,
            'in3', 'cubic_inches' => CubicInch::class,
            'bbl', 'barrels' => Barrel::class,
            'gal', 'gallons' => Gallon::class,
            'us gal', 'us_gallons' => GallonUs::class,
            'qt', 'quarts' => Quart::class,
            'us qt', 'us_quarts' => QuartUs::class,
            'pt', 'pints' => Pint::class,
            'us pt', 'us_pints' => PintUs::class,
            'cup', 'cups' => Cup::class,
            'fl oz', 'fluid_ounces' => FluidOunce::class,
            'us fl oz', 'us_fluid_ounces' => FluidOunceUs::class,
            'tbsp', 'tablespoons' => Tablespoon::class,
            'tsp', 'teaspoons' => Teaspoon::class,
            default => null,
        };
    }
}
