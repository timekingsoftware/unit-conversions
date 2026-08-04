<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Volume;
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

class VolumeTest extends ConversionTestCase
{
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
            'cubic centimeter symbol' => ['cm3', CubicCentimeter::class],
            'cubic centimeter snake' => ['cubic_centimeters', CubicCentimeter::class],
            'cubic decimeter symbol' => ['dm3', CubicDecimeter::class],
            'cubic decimeter snake' => ['cubic_decimeters', CubicDecimeter::class],
            'milliliter symbol' => ['ml', Milliliter::class],
            'milliliter plural' => ['milliliters', Milliliter::class],
            'centiliter symbol' => ['cl', Centiliter::class],
            'centiliter plural' => ['centiliters', Centiliter::class],
            'deciliter symbol' => ['dl', Deciliter::class],
            'deciliter plural' => ['deciliters', Deciliter::class],
            'liter symbol' => ['l', Liter::class],
            'liter plural' => ['liters', Liter::class],
            'cubic foot symbol' => ['ft3', CubicFoot::class],
            'cubic foot snake' => ['cubic_feet', CubicFoot::class],
            'cubic inch symbol' => ['in3', CubicInch::class],
            'cubic inch snake' => ['cubic_inches', CubicInch::class],
            'gallon symbol' => ['gal', Gallon::class],
            'gallon plural' => ['gallons', Gallon::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'cubic meter' => ['m3', CubicMeter::class, 1, 1.0],
            'cubic centimeter' => ['cm3', CubicCentimeter::class, 1, 1E-6],
            'cubic decimeter' => ['dm3', CubicDecimeter::class, 1, 0.001],
            'milliliter' => ['ml', Milliliter::class, 1, 1E-6],
            'centiliter' => ['cl', Centiliter::class, 1, 1E-5],
            'deciliter' => ['dl', Deciliter::class, 1, 1E-4],
            'liter' => ['l', Liter::class, 1, 0.001],
            'cubic foot' => ['ft3', CubicFoot::class, 1, 0.028316846592],
            'cubic inch' => ['in3', CubicInch::class, 1, 1.6387064E-5],
            // Gallons are imperial here, not US liquid gallons.
            'gallon' => ['gal', Gallon::class, 1, 0.00454609],
        ];
    }
}
