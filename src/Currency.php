<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use DateTimeImmutable;
use DateTimeInterface;
use TimeKing\UnitConversions\Currency\AustralianDollar;
use TimeKing\UnitConversions\Currency\BritishPound;
use TimeKing\UnitConversions\Currency\CanadianDollar;
use TimeKing\UnitConversions\Currency\ChineseYuan;
use TimeKing\UnitConversions\Currency\Euro;
use TimeKing\UnitConversions\Currency\JapaneseYen;
use TimeKing\UnitConversions\Currency\SwissFranc;
use TimeKing\UnitConversions\Currency\UnitedStatesDollar;
use TimeKing\UnitConversions\Exceptions\ExchangeRateException;

/**
 * Money, converted through the exchange rates published by api.frankfurter.dev, which blends the
 * rates of several central banks and quotes them here against the dollar.
 *
 * A rate is not a constant the way a foot is, so a conversion only means something for a given
 * day. Conversions use the latest published rates until `useDate()` pins them to one; nothing
 * else about the family differs from the physical ones.
 *
 * @method static Currency from(float|int $value, string $unit)
 * @method static UnitedStatesDollar fromUnitedStatesDollar(float|int $value)
 * @method static UnitedStatesDollar fromUnitedStatesDollars(float|int $value)
 * @method static AustralianDollar fromAustralianDollar(float|int $value)
 * @method static AustralianDollar fromAustralianDollars(float|int $value)
 * @method static CanadianDollar fromCanadianDollar(float|int $value)
 * @method static CanadianDollar fromCanadianDollars(float|int $value)
 * @method static SwissFranc fromSwissFranc(float|int $value)
 * @method static SwissFranc fromSwissFrancs(float|int $value)
 * @method static ChineseYuan fromChineseYuan(float|int $value)
 * @method static Euro fromEuro(float|int $value)
 * @method static Euro fromEuros(float|int $value)
 * @method static BritishPound fromBritishPound(float|int $value)
 * @method static BritishPound fromBritishPounds(float|int $value)
 * @method static JapaneseYen fromJapaneseYen(float|int $value)
 * @method Currency to(string $unit)
 * @method UnitedStatesDollar toUnitedStatesDollar()
 * @method UnitedStatesDollar toUnitedStatesDollars()
 * @method AustralianDollar toAustralianDollar()
 * @method AustralianDollar toAustralianDollars()
 * @method CanadianDollar toCanadianDollar()
 * @method CanadianDollar toCanadianDollars()
 * @method SwissFranc toSwissFranc()
 * @method SwissFranc toSwissFrancs()
 * @method ChineseYuan toChineseYuan()
 * @method Euro toEuro()
 * @method Euro toEuros()
 * @method BritishPound toBritishPound()
 * @method BritishPound toBritishPounds()
 * @method JapaneseYen toJapaneseYen()
 */
abstract class Currency extends Unit
{
    private const string ENDPOINT = 'https://api.frankfurter.dev/v2';

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = UnitedStatesDollar::class;

    /**
     * The day to convert for as `Y-m-d`, or null for the latest published rates.
     */
    private static ?string $date = null;

    /**
     * The rates fetched so far, keyed by day and then by currency code.
     *
     * They are held for the life of the process, so a long-running worker converting at the
     * latest rates should call `flushRates()` when it wants fresher ones.
     *
     * @var array<string, array<string, float>>
     */
    private static array $rates = [];

    // -----------------

    /**
     * Pins conversions to the rates published for a given day.
     *
     * How far back a currency goes is its own — `/v2/currencies` carries a start date per code — and
     * a day outside that range throws rather than falling back to a nearby one. Passing null goes
     * back to the latest published rates.
     *
     * The day stays pinned for the rest of the process, so code running under Octane or a queue
     * worker should prefer `withDate()`.
     *
     * @param  DateTimeInterface|string|null  $date  The day to convert for, as a date object or anything DateTimeImmutable parses.
     */
    public static function useDate(DateTimeInterface|string|null $date): void
    {
        self::$date = is_string($date) ? new DateTimeImmutable($date)->format('Y-m-d') : $date?->format('Y-m-d');
    }

    /**
     * Pins conversions to a given day for the length of the callback, then puts back whatever was
     * pinned before, even when the callback throws.
     *
     * @template T
     *
     * @param  DateTimeInterface|string|null  $date  The day to convert for, as a date object or anything DateTimeImmutable parses.
     * @param  callable(): T  $callback
     * @return T
     */
    public static function withDate(DateTimeInterface|string|null $date, callable $callback): mixed
    {
        $previous = self::$date;

        self::useDate($date);

        try {
            return $callback();
        } finally {
            self::$date = $previous;
        }
    }

    /**
     * Forgets every rate fetched so far, so the next conversion fetches again.
     */
    public static function flushRates(): void
    {
        self::$rates = [];
    }

    /**
     * Puts the family back the way a fresh process has it: the latest rates, none fetched yet.
     *
     * A long-running process such as Octane or a queue worker should call this as each request or
     * job starts, so a pinned day does not carry over and the latest rates do not go stale.
     */
    public static function flushState(): void
    {
        self::useDate(null);
        self::flushRates();
    }

    // -----------------

    protected function toBaseValue(float|int $value): float|int
    {
        return $value / self::rate($this->symbol);
    }

    protected function fromBaseValue(float|int $value): float|int
    {
        return $value * self::rate($this->symbol);
    }

    /**
     * The number of units of the given currency one dollar buys on the configured day.
     *
     * @param  string  $code  The ISO 4217 code of the currency, which is also its symbol.
     *
     * @throws ExchangeRateException If the rate is not published or cannot be fetched.
     */
    private static function rate(string $code): float
    {
        $date = self::$date ?? 'latest';

        return self::$rates[$date][$code] ??= self::fetchRate($date, $code);
    }

    /**
     * Fetches the single pair being converted, quoted against the family's own base unit.
     *
     * An unpublished day and an unknown currency both answer with an error status rather than an
     * empty rate, so a failed request covers them too.
     *
     * @param  string  $date  The day to fetch for, or `latest` for the most recent publication.
     *
     * @throws ExchangeRateException If the rate cannot be fetched or read.
     */
    private static function fetchRate(string $date, string $code): float
    {
        $url = self::ENDPOINT."/rate/USD/$code".($date === 'latest' ? '' : "?date=$date");

        $response = @file_get_contents($url, false, stream_context_create([
            'http' => ['timeout' => 10, 'header' => 'Accept: application/json'],
        ]));

        if ($response === false) {
            throw new ExchangeRateException("Could not fetch the $code exchange rate for $date.");
        }

        $payload = json_decode($response, true);
        $rate = is_array($payload) ? ($payload['rate'] ?? null) : null;

        if ((is_float($rate) === false && is_int($rate) === false) || $rate <= 0) {
            throw new ExchangeRateException("The $code exchange rate for $date could not be read.");
        }

        return $rate;
    }

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'usd', 'united_states_dollar', 'united_states_dollars' => UnitedStatesDollar::class,
            'aud', 'australian_dollar', 'australian_dollars' => AustralianDollar::class,
            'cad', 'canadian_dollar', 'canadian_dollars' => CanadianDollar::class,
            'chf', 'swiss_franc', 'swiss_francs' => SwissFranc::class,
            'cny', 'chinese_yuan' => ChineseYuan::class,
            'eur', 'euro', 'euros' => Euro::class,
            'gbp', 'british_pound', 'british_pounds' => BritishPound::class,
            'jpy', 'japanese_yen' => JapaneseYen::class,
            default => null,
        };
    }
}
