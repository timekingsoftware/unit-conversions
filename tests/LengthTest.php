<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Length\Centimeter;
use TimeKing\UnitConversions\Length\Decimeter;
use TimeKing\UnitConversions\Length\Foot;
use TimeKing\UnitConversions\Length\Hectometer;
use TimeKing\UnitConversions\Length\Inch;
use TimeKing\UnitConversions\Length\Kilometer;
use TimeKing\UnitConversions\Length\Meter;
use TimeKing\UnitConversions\Length\Micrometer;
use TimeKing\UnitConversions\Length\Mile;
use TimeKing\UnitConversions\Length\Millimeter;
use TimeKing\UnitConversions\Length\Nanometer;
use TimeKing\UnitConversions\Length\NauticalMile;
use TimeKing\UnitConversions\Length\Yard;

class LengthTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Length::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'm';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'kilometer symbol' => ['km', Kilometer::class],
            'kilometer plural' => ['kilometers', Kilometer::class],
            'hectometer symbol' => ['hm', Hectometer::class],
            'hectometer plural' => ['hectometers', Hectometer::class],
            'meter symbol' => ['m', Meter::class],
            'meter plural' => ['meters', Meter::class],
            'decimeter symbol' => ['dm', Decimeter::class],
            'decimeter plural' => ['decimeters', Decimeter::class],
            'centimeter symbol' => ['cm', Centimeter::class],
            'centimeter plural' => ['centimeters', Centimeter::class],
            'millimeter symbol' => ['mm', Millimeter::class],
            'millimeter plural' => ['millimeters', Millimeter::class],
            // Both the micro sign and the Greek letter mu are accepted.
            'micrometer micro sign' => ["\u{00B5}m", Micrometer::class],
            'micrometer greek mu' => ["\u{03BC}m", Micrometer::class],
            'micrometer plural' => ['micrometers', Micrometer::class],
            'nanometer symbol' => ['nm', Nanometer::class],
            'nanometer plural' => ['nanometers', Nanometer::class],
            'mile symbol' => ['mi', Mile::class],
            'mile plural' => ['miles', Mile::class],
            'yard symbol' => ['yd', Yard::class],
            'yard plural' => ['yards', Yard::class],
            'foot symbol' => ['ft', Foot::class],
            'foot plural' => ['feet', Foot::class],
            'inch symbol' => ['in', Inch::class],
            'inch plural' => ['inches', Inch::class],
            'nautical mile symbol' => ['nmi', NauticalMile::class],
            'nautical mile snake' => ['nautical_miles', NauticalMile::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'kilometer' => ['km', Kilometer::class, 1, 1000.0],
            'hectometer' => ['hm', Hectometer::class, 1, 100.0],
            'meter' => ['m', Meter::class, 1, 1.0],
            'decimeter' => ['dm', Decimeter::class, 1, 0.1],
            'centimeter' => ['cm', Centimeter::class, 1, 0.01],
            'millimeter' => ['mm', Millimeter::class, 1, 0.001],
            'micrometer' => ["\u{03BC}m", Micrometer::class, 1, 1E-6],
            'nanometer' => ['nm', Nanometer::class, 1, 1E-9],
            'mile' => ['mi', Mile::class, 1, 1609.344],
            'yard' => ['yd', Yard::class, 1, 0.9144],
            'foot' => ['ft', Foot::class, 1, 0.3048],
            'inch' => ['in', Inch::class, 1, 0.0254],
            'nautical mile' => ['nmi', NauticalMile::class, 1, 1852.0],
        ];
    }
}
