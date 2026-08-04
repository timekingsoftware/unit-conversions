<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Mass;
use TimeKing\UnitConversions\Mass\Gram;
use TimeKing\UnitConversions\Mass\Kilogram;
use TimeKing\UnitConversions\Mass\Milligram;
use TimeKing\UnitConversions\Mass\Ounce;
use TimeKing\UnitConversions\Mass\Pound;
use TimeKing\UnitConversions\Mass\Tonne;

class MassTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Mass::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'g';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'tonne symbol' => ['t', Tonne::class],
            'tonne plural' => ['tonnes', Tonne::class],
            'kilogram symbol' => ['kg', Kilogram::class],
            'kilogram plural' => ['kilograms', Kilogram::class],
            'gram symbol' => ['g', Gram::class],
            'gram plural' => ['grams', Gram::class],
            'milligram symbol' => ['mg', Milligram::class],
            'milligram plural' => ['milligrams', Milligram::class],
            'ounce symbol' => ['oz', Ounce::class],
            'ounce plural' => ['ounces', Ounce::class],
            'pound symbol' => ['lb', Pound::class],
            'pound plural' => ['pounds', Pound::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'tonne' => ['t', Tonne::class, 1, 1E6],
            'kilogram' => ['kg', Kilogram::class, 1, 1000.0],
            'gram' => ['g', Gram::class, 1, 1.0],
            'milligram' => ['mg', Milligram::class, 1, 0.001],
            'ounce' => ['oz', Ounce::class, 1, 28.349523125],
            'pound' => ['lb', Pound::class, 1, 453.59237],
        ];
    }
}
