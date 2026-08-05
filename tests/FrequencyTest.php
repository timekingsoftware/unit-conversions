<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Frequency;
use TimeKing\UnitConversions\Frequency\Gigahertz;
use TimeKing\UnitConversions\Frequency\Hertz;
use TimeKing\UnitConversions\Frequency\Kilohertz;
use TimeKing\UnitConversions\Frequency\Megahertz;
use TimeKing\UnitConversions\Frequency\RevolutionPerMinute;

class FrequencyTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Frequency::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'hz';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'gigahertz symbol' => ['GHz', Gigahertz::class],
            'gigahertz name' => ['gigahertz', Gigahertz::class],
            'megahertz symbol' => ['MHz', Megahertz::class],
            'megahertz name' => ['megahertz', Megahertz::class],
            'kilohertz symbol' => ['kHz', Kilohertz::class],
            'kilohertz name' => ['kilohertz', Kilohertz::class],
            'hertz symbol' => ['Hz', Hertz::class],
            'hertz name' => ['hertz', Hertz::class],
            'rpm symbol' => ['rpm', RevolutionPerMinute::class],
            'rpm snake' => ['revolutions_per_minute', RevolutionPerMinute::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'gigahertz' => ['GHz', Gigahertz::class, 1, 1E9],
            'megahertz' => ['MHz', Megahertz::class, 1, 1E6],
            'kilohertz' => ['kHz', Kilohertz::class, 1, 1000.0],
            'hertz' => ['Hz', Hertz::class, 1, 1.0],
            // One revolution per minute is one cycle every 60 seconds.
            'revolution per minute' => ['rpm', RevolutionPerMinute::class, 60, 1.0],
        ];
    }
}
