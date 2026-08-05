<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Mass;
use TimeKing\UnitConversions\Mass\Carat;
use TimeKing\UnitConversions\Mass\Grain;
use TimeKing\UnitConversions\Mass\Gram;
use TimeKing\UnitConversions\Mass\Kilogram;
use TimeKing\UnitConversions\Mass\LongTon;
use TimeKing\UnitConversions\Mass\Microgram;
use TimeKing\UnitConversions\Mass\Milligram;
use TimeKing\UnitConversions\Mass\Ounce;
use TimeKing\UnitConversions\Mass\Pound;
use TimeKing\UnitConversions\Mass\ShortTon;
use TimeKing\UnitConversions\Mass\Stone;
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
            // Both the micro sign and the Greek letter mu are accepted, as is the
            // 'mcg' spelling used to avoid them altogether.
            'microgram micro sign' => ["\u{00B5}g", Microgram::class],
            'microgram greek mu' => ["\u{03BC}g", Microgram::class],
            'microgram mcg' => ['mcg', Microgram::class],
            'microgram plural' => ['micrograms', Microgram::class],
            'carat symbol' => ['ct', Carat::class],
            'carat plural' => ['carats', Carat::class],
            'long ton symbol' => ['long tn', LongTon::class],
            'long ton snake' => ['long_tons', LongTon::class],
            'short ton symbol' => ['short tn', ShortTon::class],
            'short ton snake' => ['short_tons', ShortTon::class],
            'stone symbol' => ['st', Stone::class],
            'stone plural' => ['stones', Stone::class],
            'pound symbol' => ['lb', Pound::class],
            'pound plural' => ['pounds', Pound::class],
            'ounce symbol' => ['oz', Ounce::class],
            'ounce plural' => ['ounces', Ounce::class],
            'grain symbol' => ['gr', Grain::class],
            'grain plural' => ['grains', Grain::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'tonne' => ['t', Tonne::class, 1, 1E6],
            'kilogram' => ['kg', Kilogram::class, 1, 1000.0],
            'gram' => ['g', Gram::class, 1, 1.0],
            'milligram' => ['mg', Milligram::class, 1, 0.001],
            'microgram' => ["\u{03BC}g", Microgram::class, 1, 1E-6],
            // The metric carat is exactly 200 mg.
            'carat' => ['ct', Carat::class, 1, 0.2],
            // A long ton is 2240 avoirdupois pounds, a short ton 2000 of them.
            'long ton' => ['long tn', LongTon::class, 1, 2240 * 453.59237],
            'short ton' => ['short tn', ShortTon::class, 1, 2000 * 453.59237],
            // A stone is 14 avoirdupois pounds; a grain is exactly 64.79891 mg.
            'stone' => ['st', Stone::class, 1, 14 * 453.59237],
            'pound' => ['lb', Pound::class, 1, 453.59237],
            'ounce' => ['oz', Ounce::class, 1, 28.349523125],
            'grain' => ['gr', Grain::class, 1, 0.06479891],
        ];
    }
}
