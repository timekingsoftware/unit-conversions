<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Area\Acre;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareCentimeter;
use TimeKing\UnitConversions\Area\SquareDecimeter;
use TimeKing\UnitConversions\Area\SquareFoot;
use TimeKing\UnitConversions\Area\SquareInch;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Area\SquareMeter;
use TimeKing\UnitConversions\Area\SquareMile;
use TimeKing\UnitConversions\Area\SquareMillimeter;
use TimeKing\UnitConversions\Area\SquareYard;

class AreaTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Area::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'm2';
    }

    /**
     * The area factors are exact by definition rather than rounded to six significant
     * digits, so the conversions are held to a tighter tolerance than the shared default.
     */
    protected function assertUnitValue(float|int $expected, float|int $actual): void
    {
        $this->assertEqualsWithDelta($expected, $actual, abs($expected) * 1E-9 + 1E-12);
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'hectare symbol' => ['ha', Hectare::class],
            'hectare plural' => ['hectares', Hectare::class],
            'square kilometer symbol' => ['km2', SquareKilometer::class],
            'square kilometer snake' => ['square_kilometers', SquareKilometer::class],
            'square meter symbol' => ['m2', SquareMeter::class],
            'square meter snake' => ['square_meters', SquareMeter::class],
            'square decimeter symbol' => ['dm2', SquareDecimeter::class],
            'square decimeter snake' => ['square_decimeters', SquareDecimeter::class],
            'square centimeter symbol' => ['cm2', SquareCentimeter::class],
            'square centimeter snake' => ['square_centimeters', SquareCentimeter::class],
            'square millimeter symbol' => ['mm2', SquareMillimeter::class],
            'square millimeter snake' => ['square_millimeters', SquareMillimeter::class],
            'square mile symbol' => ['mi2', SquareMile::class],
            'square mile snake' => ['square_miles', SquareMile::class],
            'acre symbol' => ['ac', Acre::class],
            'acre plural' => ['acres', Acre::class],
            'square yard symbol' => ['yd2', SquareYard::class],
            'square yard snake' => ['square_yards', SquareYard::class],
            'square foot symbol' => ['ft2', SquareFoot::class],
            'square foot snake' => ['square_feet', SquareFoot::class],
            'square inch symbol' => ['in2', SquareInch::class],
            'square inch snake' => ['square_inches', SquareInch::class],
        ];
    }

    /**
     * One of each unit expressed in square meters, using the exact defined constants.
     */
    public static function conversions(): array
    {
        return [
            'square kilometer' => ['km2', SquareKilometer::class, 1, 1E6],
            'hectare' => ['ha', Hectare::class, 1, 1E4],
            'square meter' => ['m2', SquareMeter::class, 1, 1.0],
            'square decimeter' => ['dm2', SquareDecimeter::class, 1, 1E-2],
            'square centimeter' => ['cm2', SquareCentimeter::class, 1, 1E-4],
            'square millimeter' => ['mm2', SquareMillimeter::class, 1, 1E-6],
            'square mile' => ['mi2', SquareMile::class, 1, 2589988.110336],
            // The international acre of 4840 square yards.
            'acre' => ['ac', Acre::class, 1, 4046.8564224],
            'square yard' => ['yd2', SquareYard::class, 1, 0.83612736],
            'square foot' => ['ft2', SquareFoot::class, 1, 0.09290304],
            'square inch' => ['in2', SquareInch::class, 1, 0.00064516],
        ];
    }
}
