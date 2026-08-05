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
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Hertz::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'ghz', 'gigahertz' => Gigahertz::class,
            // 'mhz' is megahertz: identifiers are matched lowercased, so millihertz
            // cannot be told apart from it and is left out of the family.
            'mhz', 'megahertz' => Megahertz::class,
            'khz', 'kilohertz' => Kilohertz::class,
            'hz', 'hertz' => Hertz::class,
            'rpm', 'revolutions_per_minute' => RevolutionPerMinute::class,
            default => null,
        };
    }
}
