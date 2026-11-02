<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Frequency\Gigahertz;
use TimeKing\UnitConversions\Frequency\Hertz;
use TimeKing\UnitConversions\Frequency\Kilohertz;
use TimeKing\UnitConversions\Frequency\Megahertz;
use TimeKing\UnitConversions\Frequency\RevolutionPerMinute;

/**
 * @method static Frequency from(float|int $value, string $unit)
 * @method static Frequency parse(string $value, ?string $locale = null)
 * @method static Gigahertz fromGigahertz(float|int $value)
 * @method static Megahertz fromMegahertz(float|int $value)
 * @method static Kilohertz fromKilohertz(float|int $value)
 * @method static Hertz fromHertz(float|int $value)
 * @method static RevolutionPerMinute fromRevolutionsPerMinute(float|int $value)
 * @method Frequency to(string $unit)
 * @method Gigahertz toGigahertz()
 * @method Megahertz toMegahertz()
 * @method Kilohertz toKilohertz()
 * @method Hertz toHertz()
 * @method RevolutionPerMinute toRevolutionsPerMinute()
 */
abstract class Frequency extends Unit
{
    protected const array IDENTIFIERS = [
        Gigahertz::class => ['ghz', 'gigahertz'],
        // 'mhz' is megahertz: identifiers are matched lowercased, so millihertz
        // cannot be told apart from it and is left out of the family.
        Megahertz::class => ['mhz', 'megahertz'],
        Kilohertz::class => ['khz', 'kilohertz'],
        Hertz::class => ['hz', 'hertz'],
        RevolutionPerMinute::class => ['rpm', 'revolutions_per_minute'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Hertz::class;
}
