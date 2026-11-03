<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use DateInterval;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Time;
use TimeKing\UnitConversions\Time\Day;
use TimeKing\UnitConversions\Time\Hour;
use TimeKing\UnitConversions\Time\Microsecond;
use TimeKing\UnitConversions\Time\Millisecond;
use TimeKing\UnitConversions\Time\Minute;
use TimeKing\UnitConversions\Time\Second;
use TimeKing\UnitConversions\Time\Week;

final class TimeTest extends FamilyTestCase
{
    protected string $family = Time::class;

    protected string $baseUnit = 's';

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
            'minute symbol' => ['min', Minute::class],
            'minute short symbol' => ['m', Minute::class],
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

    /**
     * @return array<string, array{DateInterval}>
     */
    public static function intervalsWithoutAFixedLength(): array
    {
        return [
            'months' => [new DateInterval('P1M')],
            'years' => [new DateInterval('P1Y')],
            // Even one that reads like a fixed length: such an interval keeps only its text.
            'made from a string' => [DateInterval::createFromDateString('1 day')],
        ];
    }

    /**
     * @return array<string, array{float}>
     */
    public static function secondsADateIntervalCannotHold(): array
    {
        return [
            'more microseconds than an int holds' => [1E13],
            'infinite' => [INF],
            'negative infinite' => [-INF],
            'not a number' => [NAN],
        ];
    }

    // -----------------

    public function test_reads_the_length_of_a_date_interval(): void
    {
        $interval = new DateInterval('P1DT2H30M15S');
        $interval->f = 0.5;

        $this->assertEquals(new Second(95415.5), Time::fromDateInterval($interval));
    }

    public function test_converts_a_date_interval_into_the_unit_it_is_called_on(): void
    {
        $this->assertEquals(new Hour(1.5), Hour::fromDateInterval(new DateInterval('PT90M')));
    }

    // diff() counts months too, but also the days they make up, so the interval has a length after all.
    public function test_counts_the_days_of_an_interval_diff_returns(): void
    {
        $january = new DateTimeImmutable('2026-01-01');
        $march = new DateTimeImmutable('2026-03-01 12:00');

        $this->assertEquals(new Day(59.5), Day::fromDateInterval($january->diff($march)));
        $this->assertEquals(new Day(-59.5), Day::fromDateInterval($march->diff($january)));
    }

    #[DataProvider('intervalsWithoutAFixedLength')]
    public function test_rejects_an_interval_without_a_fixed_length(DateInterval $interval): void
    {
        $this->expectException(InvalidUnitException::class);

        Time::fromDateInterval($interval);
    }

    public function test_turns_into_a_date_interval_of_days_hours_minutes_and_seconds(): void
    {
        $this->assertSame('+ 1 12 30 15 500000', Time::fromSeconds(131415.5)->toDateInterval()->format('%R %d %h %i %s %F'));
        $this->assertSame('+ 14 0 0 0 000000', Time::fromWeeks(2)->toDateInterval()->format('%R %d %h %i %s %F'));
        $this->assertSame('- 1 12 0 0 000000', Time::fromDays(-1.5)->toDateInterval()->format('%R %d %h %i %s %F'));
    }

    // 0.3 hours comes out of the conversion as 1079.9999999999998 seconds, which is 18 minutes.
    public function test_rounds_the_interval_to_the_microsecond_it_can_hold(): void
    {
        $this->assertSame('0 18 0 000000', Time::fromHours(0.3)->toDateInterval()->format('%h %i %s %F'));
    }

    public function test_moves_a_date_by_its_interval(): void
    {
        $this->assertSame('2026-01-02 12:00', new DateTimeImmutable('2026-01-01')->add(Time::fromHours(36)->toDateInterval())->format('Y-m-d H:i'));
        $this->assertSame('2025-12-31 12:00', new DateTimeImmutable('2026-01-01')->add(Time::fromHours(-12)->toDateInterval())->format('Y-m-d H:i'));
    }

    public function test_reads_back_its_own_date_interval(): void
    {
        $this->assertEquals(new Second(130500.25), Time::fromDateInterval(Time::fromSeconds(130500.25)->toDateInterval()));
    }

    public function test_turns_the_longest_value_an_int_of_microseconds_holds_into_a_date_interval(): void
    {
        $this->assertSame(104166666, Time::fromSeconds(9E12)->toDateInterval()->d);
    }

    #[DataProvider('secondsADateIntervalCannotHold')]
    public function test_refuses_to_turn_a_value_a_date_interval_cannot_hold_into_one(float $seconds): void
    {
        $this->expectException(InvalidUnitException::class);

        Time::fromSeconds($seconds)->toDateInterval();
    }

    // 'm' is a meter everywhere else, so a minute is written as 'min'.
    public function test_formats_a_minute_as_min(): void
    {
        $this->assertSame('90.00 min', Time::fromMinutes(90)->format(locale: 'en'));
    }
}
