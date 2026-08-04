<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Time;
use TimeKing\UnitConversions\Time\Day;
use TimeKing\UnitConversions\Time\Hour;
use TimeKing\UnitConversions\Time\Microsecond;
use TimeKing\UnitConversions\Time\Millisecond;
use TimeKing\UnitConversions\Time\Minute;
use TimeKing\UnitConversions\Time\Second;
use TimeKing\UnitConversions\Time\Week;

class TimeTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Time::class;
    }

    protected static function baseIdentifier(): string
    {
        return 's';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'week symbol' => ['w', Week::class],
            'week plural' => ['weeks', Week::class],
            'day symbol' => ['d', Day::class],
            'day plural' => ['days', Day::class],
            'hour symbol' => ['h', Hour::class],
            'hour plural' => ['hours', Hour::class],
            'minute symbol' => ['m', Minute::class],
            'minute plural' => ['minutes', Minute::class],
            'second symbol' => ['s', Second::class],
            'second plural' => ['seconds', Second::class],
            'millisecond symbol' => ['ms', Millisecond::class],
            'millisecond plural' => ['milliseconds', Millisecond::class],
            // Both the micro sign and the Greek letter mu are accepted.
            'microsecond micro sign' => ["\u{00B5}s", Microsecond::class],
            'microsecond greek mu' => ["\u{03BC}s", Microsecond::class],
            'microsecond plural' => ['microseconds', Microsecond::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'week' => ['w', Week::class, 1, 604800.0],
            'day' => ['d', Day::class, 1, 86400.0],
            'hour' => ['h', Hour::class, 1, 3600.0],
            'minute' => ['m', Minute::class, 1, 60.0],
            'second' => ['s', Second::class, 1, 1.0],
            'millisecond' => ['ms', Millisecond::class, 1, 0.001],
            'microsecond' => ["\u{03BC}s", Microsecond::class, 1, 1E-6],
        ];
    }
}
