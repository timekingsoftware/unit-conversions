<?php

declare(strict_types=1);

use TimeKing\UnitConversions\Frequency;
use TimeKing\UnitConversions\Frequency\Gigahertz;
use TimeKing\UnitConversions\Frequency\Hertz;
use TimeKing\UnitConversions\Frequency\Kilohertz;
use TimeKing\UnitConversions\Frequency\Megahertz;
use TimeKing\UnitConversions\Frequency\RevolutionPerMinute;

familyContract(
    family: Frequency::class,
    baseUnit: 'hz',
    identifiers: [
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
    ],
    conversions: [
        'gigahertz' => ['GHz', Gigahertz::class, 1, 1E9],
        'megahertz' => ['MHz', Megahertz::class, 1, 1E6],
        'kilohertz' => ['kHz', Kilohertz::class, 1, 1000.0],
        'hertz' => ['Hz', Hertz::class, 1, 1.0],
        // One revolution per minute is one cycle every 60 seconds.
        'revolution per minute' => ['rpm', RevolutionPerMinute::class, 60, 1.0],
    ],
);
