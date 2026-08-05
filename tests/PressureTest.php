<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Pressure;
use TimeKing\UnitConversions\Pressure\Atmosphere;
use TimeKing\UnitConversions\Pressure\Bar;
use TimeKing\UnitConversions\Pressure\Hectopascal;
use TimeKing\UnitConversions\Pressure\InchOfMercury;
use TimeKing\UnitConversions\Pressure\Kilopascal;
use TimeKing\UnitConversions\Pressure\Megapascal;
use TimeKing\UnitConversions\Pressure\Millibar;
use TimeKing\UnitConversions\Pressure\MillimeterOfMercury;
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
            'megapascal symbol' => ['MPa', Megapascal::class],
            'megapascal plural' => ['megapascals', Megapascal::class],
            'kilopascal symbol' => ['kPa', Kilopascal::class],
            'kilopascal plural' => ['kilopascals', Kilopascal::class],
            'hectopascal symbol' => ['hPa', Hectopascal::class],
            'hectopascal plural' => ['hectopascals', Hectopascal::class],
            'pascal symbol' => ['Pa', Pascal::class],
            'pascal lowercase symbol' => ['pa', Pascal::class],
            'pascal plural' => ['pascals', Pascal::class],
            'bar symbol' => ['bar', Bar::class],
            'bar plural' => ['bars', Bar::class],
            'millibar symbol' => ['mbar', Millibar::class],
            'millibar plural' => ['millibars', Millibar::class],
            'atmosphere symbol' => ['atm', Atmosphere::class],
            'atmosphere plural' => ['atmospheres', Atmosphere::class],
            'millimeter of mercury symbol' => ['mmHg', MillimeterOfMercury::class],
            // The torr differs by about one part in seven million and is treated as equal.
            'millimeter of mercury torr' => ['torr', MillimeterOfMercury::class],
            'millimeter of mercury snake' => ['millimeters_of_mercury', MillimeterOfMercury::class],
            'inch of mercury symbol' => ['inHg', InchOfMercury::class],
            'inch of mercury snake' => ['inches_of_mercury', InchOfMercury::class],
            'psi symbol' => ['psi', PoundPerSquareInch::class],
            'psi snake' => ['pounds_per_square_inch', PoundPerSquareInch::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'megapascal' => ['MPa', Megapascal::class, 1, 1E6],
            'kilopascal' => ['kPa', Kilopascal::class, 1, 1000.0],
            'hectopascal' => ['hPa', Hectopascal::class, 1, 100.0],
            'pascal' => ['Pa', Pascal::class, 1, 1.0],
            'bar' => ['bar', Bar::class, 1, 100000.0],
            // A millibar is exactly a hectopascal.
            'millibar' => ['mbar', Millibar::class, 1, 100.0],
            // The standard atmosphere is defined as exactly 101325 Pa.
            'atmosphere' => ['atm', Atmosphere::class, 1, 101325.0],
            // The conventional mmHg is 13595.1 kg/m³ under 9.80665 m/s² over one millimeter.
            'millimeter of mercury' => ['mmHg', MillimeterOfMercury::class, 1, 13595.1 * 9.80665 * 0.001],
            'inch of mercury' => ['inHg', InchOfMercury::class, 1, 25.4 * 13595.1 * 9.80665 * 0.001],
            'pound per square inch' => ['psi', PoundPerSquareInch::class, 1, 6894.757293168361],
        ];
    }
}
