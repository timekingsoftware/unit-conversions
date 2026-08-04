<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Speed;
use TimeKing\UnitConversions\Speed\FootPerSecond;
use TimeKing\UnitConversions\Speed\KilometerPerHour;
use TimeKing\UnitConversions\Speed\Knot;
use TimeKing\UnitConversions\Speed\MeterPerSecond;
use TimeKing\UnitConversions\Speed\MilePerHour;

class SpeedTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Speed::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'm/s';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'meter per second symbol' => ['m/s', MeterPerSecond::class],
            'meter per second snake' => ['meters_per_second', MeterPerSecond::class],
            'kilometer per hour symbol' => ['km/h', KilometerPerHour::class],
            'kilometer per hour snake' => ['kilometers_per_hour', KilometerPerHour::class],
            'foot per second symbol' => ['ft/s', FootPerSecond::class],
            'foot per second snake' => ['feet_per_second', FootPerSecond::class],
            'mile per hour symbol' => ['mph', MilePerHour::class],
            'mile per hour snake' => ['miles_per_hour', MilePerHour::class],
            'knot symbol' => ['kn', Knot::class],
            'knot plural' => ['knots', Knot::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'meter per second' => ['m/s', MeterPerSecond::class, 1, 1.0],
            'kilometer per hour' => ['km/h', KilometerPerHour::class, 1, 1 / 3.6],
            'foot per second' => ['ft/s', FootPerSecond::class, 1, 0.3048],
            'mile per hour' => ['mph', MilePerHour::class, 1, 0.44704],
            'knot' => ['kn', Knot::class, 1, 1852 / 3600],
        ];
    }
}
