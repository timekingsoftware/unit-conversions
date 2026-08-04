<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Pressure;
use TimeKing\UnitConversions\Pressure\Atmosphere;
use TimeKing\UnitConversions\Pressure\Bar;
use TimeKing\UnitConversions\Pressure\Pascal;
use TimeKing\UnitConversions\Pressure\PoundPerSquareInch;

class PressureTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Pressure::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'pa';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'pascal symbol' => ['Pa', Pascal::class],
            'pascal lowercase symbol' => ['pa', Pascal::class],
            'pascal plural' => ['pascals', Pascal::class],
            'bar symbol' => ['bar', Bar::class],
            'bar plural' => ['bars', Bar::class],
            'atmosphere symbol' => ['atm', Atmosphere::class],
            'atmosphere plural' => ['atmospheres', Atmosphere::class],
            'psi symbol' => ['psi', PoundPerSquareInch::class],
            'psi snake' => ['pounds_per_square_inch', PoundPerSquareInch::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'pascal' => ['Pa', Pascal::class, 1, 1.0],
            'bar' => ['bar', Bar::class, 1, 100000.0],
            // The standard atmosphere is defined as exactly 101325 Pa.
            'atmosphere' => ['atm', Atmosphere::class, 1, 101325.0],
            'pound per square inch' => ['psi', PoundPerSquareInch::class, 1, 6894.757293168361],
        ];
    }
}
