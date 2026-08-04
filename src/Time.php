<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Time\Day;
use TimeKing\UnitConversions\Time\Hour;
use TimeKing\UnitConversions\Time\Microsecond;
use TimeKing\UnitConversions\Time\Millisecond;
use TimeKing\UnitConversions\Time\Minute;
use TimeKing\UnitConversions\Time\Second;
use TimeKing\UnitConversions\Time\Week;

/**
 * @method static Time from(float|int $value, string $unit)
 * @method static Week fromWeeks(float|int $value)
 * @method static Day fromDays(float|int $value)
 * @method static Hour fromHours(float|int $value)
 * @method static Minute fromMinutes(float|int $value)
 * @method static Second fromSeconds(float|int $value)
 * @method static Millisecond fromMilliseconds(float|int $value)
 * @method static Microsecond fromMicroseconds(float|int $value)
 * @method Time to(string $unit)
 * @method Week toWeeks()
 * @method Day toDays()
 * @method Hour toHours()
 * @method Minute toMinutes()
 * @method Second toSeconds()
 * @method Millisecond toMilliseconds()
 * @method Microsecond toMicroseconds()
 */
abstract class Time extends Unit
{
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Second::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'w', 'weeks' => Week::class,
            'd', 'days' => Day::class,
            'h', 'hours' => Hour::class,
            'm', 'minutes' => Minute::class,
            's', 'seconds' => Second::class,
            'ms', 'milliseconds' => Millisecond::class,
            "\u{00B5}s", "\u{03BC}s", 'microseconds' => Microsecond::class,
            default => null,
        };
    }
}
