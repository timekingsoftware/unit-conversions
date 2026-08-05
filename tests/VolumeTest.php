<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Volume;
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

class VolumeTest extends ConversionTestCase
{
    /**
     * The imperial gallon in cubic meters, the volume the imperial units divide.
     */
    private const float IMPERIAL_GALLON = 0.00454609;

    /**
     * The US liquid gallon in cubic meters, the volume the US units divide.
     */
    private const float US_GALLON = 0.003785411784;

    protected static function family(): string
    {
        return Volume::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'm3';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'cubic meter symbol' => ['m3', CubicMeter::class],
            'cubic meter snake' => ['cubic_meters', CubicMeter::class],
            'cubic decimeter symbol' => ['dm3', CubicDecimeter::class],
            'cubic decimeter snake' => ['cubic_decimeters', CubicDecimeter::class],
            'cubic centimeter symbol' => ['cm3', CubicCentimeter::class],
            'cubic centimeter snake' => ['cubic_centimeters', CubicCentimeter::class],
            'cubic millimeter symbol' => ['mm3', CubicMillimeter::class],
            'cubic millimeter snake' => ['cubic_millimeters', CubicMillimeter::class],
            'hectoliter symbol' => ['hl', Hectoliter::class],
            'hectoliter plural' => ['hectoliters', Hectoliter::class],
            'liter symbol' => ['l', Liter::class],
            'liter plural' => ['liters', Liter::class],
            'deciliter symbol' => ['dl', Deciliter::class],
            'deciliter plural' => ['deciliters', Deciliter::class],
            'centiliter symbol' => ['cl', Centiliter::class],
            'centiliter plural' => ['centiliters', Centiliter::class],
            'milliliter symbol' => ['ml', Milliliter::class],
            'milliliter plural' => ['milliliters', Milliliter::class],
            'cubic yard symbol' => ['yd3', CubicYard::class],
            'cubic yard snake' => ['cubic_yards', CubicYard::class],
            'cubic foot symbol' => ['ft3', CubicFoot::class],
            'cubic foot snake' => ['cubic_feet', CubicFoot::class],
            'cubic inch symbol' => ['in3', CubicInch::class],
            'cubic inch snake' => ['cubic_inches', CubicInch::class],
            'barrel symbol' => ['bbl', Barrel::class],
            'barrel plural' => ['barrels', Barrel::class],
            'gallon symbol' => ['gal', Gallon::class],
            'gallon plural' => ['gallons', Gallon::class],
            'us gallon symbol' => ['US gal', GallonUs::class],
            'us gallon snake' => ['us_gallons', GallonUs::class],
            'quart symbol' => ['qt', Quart::class],
            'quart plural' => ['quarts', Quart::class],
            'us quart symbol' => ['US qt', QuartUs::class],
            'us quart snake' => ['us_quarts', QuartUs::class],
            'pint symbol' => ['pt', Pint::class],
            'pint plural' => ['pints', Pint::class],
            'us pint symbol' => ['US pt', PintUs::class],
            'us pint snake' => ['us_pints', PintUs::class],
            'cup symbol' => ['cup', Cup::class],
            'cup plural' => ['cups', Cup::class],
            'fluid ounce symbol' => ['fl oz', FluidOunce::class],
            'fluid ounce plural' => ['fluid_ounces', FluidOunce::class],
            'us fluid ounce symbol' => ['US fl oz', FluidOunceUs::class],
            'us fluid ounce snake' => ['us_fluid_ounces', FluidOunceUs::class],
            'tablespoon symbol' => ['tbsp', Tablespoon::class],
            'tablespoon plural' => ['tablespoons', Tablespoon::class],
            'teaspoon symbol' => ['tsp', Teaspoon::class],
            'teaspoon plural' => ['teaspoons', Teaspoon::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'cubic meter' => ['m3', CubicMeter::class, 1, 1.0],
            'cubic decimeter' => ['dm3', CubicDecimeter::class, 1, 0.001],
            'cubic centimeter' => ['cm3', CubicCentimeter::class, 1, 1E-6],
            'cubic millimeter' => ['mm3', CubicMillimeter::class, 1, 1E-9],
            'hectoliter' => ['hl', Hectoliter::class, 1, 0.1],
            'liter' => ['l', Liter::class, 1, 0.001],
            'deciliter' => ['dl', Deciliter::class, 1, 1E-4],
            'centiliter' => ['cl', Centiliter::class, 1, 1E-5],
            'milliliter' => ['ml', Milliliter::class, 1, 1E-6],
            // A yard is exactly 0.9144 m, a foot 0.3048 m and an inch 0.0254 m.
            'cubic yard' => ['yd3', CubicYard::class, 1, 0.9144 ** 3],
            'cubic foot' => ['ft3', CubicFoot::class, 1, 0.028316846592],
            'cubic inch' => ['in3', CubicInch::class, 1, 1.6387064E-5],
            // The oil barrel is 42 US liquid gallons.
            'barrel' => ['bbl', Barrel::class, 1, 42 * self::US_GALLON],
            // Imperial gallons split into 4 quarts, 8 pints and 160 fluid ounces.
            'gallon' => ['gal', Gallon::class, 1, self::IMPERIAL_GALLON],
            'quart' => ['qt', Quart::class, 1, self::IMPERIAL_GALLON / 4],
            'pint' => ['pt', Pint::class, 1, self::IMPERIAL_GALLON / 8],
            'fluid ounce' => ['fl oz', FluidOunce::class, 1, self::IMPERIAL_GALLON / 160],
            // US liquid gallons split into 4 quarts, 8 pints and 128 fluid ounces; a cup
            // is 8 of those ounces, a tablespoon half an ounce and a teaspoon a third of that.
            'us gallon' => ['US gal', GallonUs::class, 1, self::US_GALLON],
            'us quart' => ['US qt', QuartUs::class, 1, self::US_GALLON / 4],
            'us pint' => ['US pt', PintUs::class, 1, self::US_GALLON / 8],
            'us fluid ounce' => ['US fl oz', FluidOunceUs::class, 1, self::US_GALLON / 128],
            'cup' => ['cup', Cup::class, 1, self::US_GALLON / 16],
            'tablespoon' => ['tbsp', Tablespoon::class, 1, self::US_GALLON / 256],
            'teaspoon' => ['tsp', Teaspoon::class, 1, self::US_GALLON / 768],
        ];
    }
}
