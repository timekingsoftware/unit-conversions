<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use DateInterval;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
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
    protected const array IDENTIFIERS = [
        Week::class => ['w', 'weeks'],
        Day::class => ['d', 'days'],
        Hour::class => ['h', 'hours'],
        Minute::class => ['min', 'm', 'minutes'],
        Second::class => ['s', 'seconds'],
        Millisecond::class => ['ms', 'milliseconds'],
        Microsecond::class => ["\u{00B5}s", "\u{03BC}s", 'microseconds'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Second::class;

    // -----------------

    /**
     * The length of a DateInterval, such as one `diff()` returns, in seconds when called on the
     * family and converted into the unit when called on one.
     *
     * A day counts as 86,400 seconds, as `Day` does. A month or a year has no fixed length, so an
     * interval counting them only converts when it came from `diff()`, which counts its days too.
     *
     * @throws InvalidUnitException If the interval counts months or years, or was made by `createFromDateString()`, which keeps only its text.
     */
    public static function fromDateInterval(DateInterval $interval): Time
    {
        // Public since PHP 8.2, but missing from PHPStan's stubs, so it is read as an array key.
        $fromString = get_object_vars($interval)['from_string'] ?? false;

        if ($fromString === true || ($interval->days === false && ($interval->y !== 0 || $interval->m !== 0))) {
            throw new InvalidUnitException('A DateInterval in months or years has no fixed length, and one made by createFromDateString() keeps only its text.');
        }

        $days = $interval->days === false ? $interval->d : $interval->days;
        $seconds = $days * 86400 + $interval->h * 3600 + $interval->i * 60 + $interval->s + $interval->f;

        return static::fromUnit($interval->invert === 1 ? -$seconds : $seconds, Second::class);
    }

    /**
     * The value as a DateInterval of days, hours, minutes, seconds and microseconds, which
     * `DateTime::add()` and `sub()` take. A negative value gives an inverted interval.
     *
     * @throws InvalidUnitException If the value is not finite, or has more microseconds than an int holds.
     */
    public function toDateInterval(): DateInterval
    {
        $seconds = $this->convertTo(Second::class)->value;
        $rounded = round(abs($seconds) * 1E6);

        // Also false for NAN and INF.
        if (($rounded < PHP_INT_MAX) === false) {
            throw new InvalidUnitException('Only a finite Time shorter than about 292,000 years fits in a DateInterval.');
        }

        $microseconds = (int) $rounded;

        $interval = new DateInterval('PT0S');
        $interval->d = intdiv($microseconds, 86_400_000_000);
        $interval->h = intdiv($microseconds, 3_600_000_000) % 24;
        $interval->i = intdiv($microseconds, 60_000_000) % 60;
        $interval->s = intdiv($microseconds, 1_000_000) % 60;
        $interval->f = $microseconds % 1_000_000 / 1E6;
        $interval->invert = $seconds < 0 ? 1 : 0;

        return $interval;
    }
}
