<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Power;
use TimeKing\UnitConversions\Power\Gigawatt;
use TimeKing\UnitConversions\Power\Horsepower;
use TimeKing\UnitConversions\Power\HorsepowerMetric;
use TimeKing\UnitConversions\Power\Kilowatt;
use TimeKing\UnitConversions\Power\Megawatt;
use TimeKing\UnitConversions\Power\Watt;

class PowerTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Power::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'w';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'gigawatt symbol' => ['GW', Gigawatt::class],
            'gigawatt plural' => ['gigawatts', Gigawatt::class],
            'megawatt symbol' => ['MW', Megawatt::class],
            'megawatt plural' => ['megawatts', Megawatt::class],
            'kilowatt symbol' => ['kW', Kilowatt::class],
            'kilowatt plural' => ['kilowatts', Kilowatt::class],
            'watt symbol' => ['W', Watt::class],
            'watt plural' => ['watts', Watt::class],
            'horsepower symbol' => ['hp', Horsepower::class],
            'horsepower name' => ['horsepower', Horsepower::class],
            'metric horsepower symbol' => ['PS', HorsepowerMetric::class],
            'metric horsepower snake' => ['horsepower_metric', HorsepowerMetric::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'gigawatt' => ['GW', Gigawatt::class, 1, 1E9],
            'megawatt' => ['MW', Megawatt::class, 1, 1E6],
            'kilowatt' => ['kW', Kilowatt::class, 1, 1000.0],
            'watt' => ['W', Watt::class, 1, 1.0],
            // Mechanical horsepower is 550 foot-pounds-force per second.
            'horsepower' => ['hp', Horsepower::class, 1, 550 * 0.3048 * 4.4482216152605],
            // Metric horsepower is 75 kilogram-force meters per second.
            'metric horsepower' => ['PS', HorsepowerMetric::class, 1, 75 * 9.80665],
        ];
    }
}
