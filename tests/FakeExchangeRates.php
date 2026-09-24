<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

/**
 * A stream wrapper standing in for api.frankfurter.dev, registered over `https` for the length of
 * a test so the exchange rate path is covered without a request leaving the machine.
 *
 * It serves the rate for the currency the URL's pair names and nothing else, so a test can assert
 * that a conversion fetched the currency it was supposed to. `$rates` holds how much of a currency
 * one dollar buys; a pair asked for the other way round gets the inverse. A code that is not in
 * `$rates` answers without one, which is how the unreadable-response path is reached.
 */
final class FakeExchangeRates
{
    /**
     * The rates available to serve, by currency code. Served as given, so a test can hand out a malformed one.
     *
     * @var array<string, mixed>
     */
    public static array $rates = [];

    /**
     * Every URL requested since registration, in order.
     *
     * @var array<int, string>
     */
    public static array $requests = [];

    /**
     * Whether to fail the request rather than serve it.
     */
    public static bool $fails = false;

    /**
     * The day to answer for, or null for the one the URL asks for. The feed answers a day without
     * a rate of its own with an earlier day's, which is how that is played here.
     */
    public static ?string $answersFor = null;

    /**
     * The stream context, which PHP assigns to this property. Declared so it is not created
     * dynamically, which is deprecated and would fail the suite as a warning.
     *
     * @var resource|null
     */
    public $context;

    private string $response = '';

    private int $offset = 0;

    // -----------------

    public static function register(): void
    {
        self::$requests = [];
        self::$fails = false;
        self::$answersFor = null;

        stream_wrapper_unregister('https');
        stream_wrapper_register('https', self::class);
    }

    public static function restore(): void
    {
        stream_wrapper_restore('https');
    }

    // -----------------

    public function stream_open(string $path, string $mode, int $options, ?string &$openedPath): bool
    {
        self::$requests[] = $path;

        if (self::$fails) {
            return false;
        }

        preg_match('#/rate/(\w+)/(\w+)$#', (string) parse_url($path, PHP_URL_PATH), $pair);
        parse_str((string) parse_url($path, PHP_URL_QUERY), $query);

        $base = $pair[1] ?? '';
        $quote = $pair[2] ?? '';

        // Asked the other way round, as a precious metal is, the answer is the dollar price of one unit.
        $rate = $base === 'USD' ? self::$rates[$quote] ?? null : self::inverse(self::$rates[$base] ?? null);

        $this->response = (string) json_encode($rate === null ? [] : ['date' => self::$answersFor ?? $query['date'] ?? null, 'rate' => $rate]);

        return true;
    }

    /**
     * The dollar price of one unit, for a rate that says how much of it a dollar buys.
     */
    private static function inverse(mixed $rate): mixed
    {
        return is_float($rate) || is_int($rate) ? 1 / $rate : $rate;
    }

    public function stream_read(int $count): string
    {
        $chunk = substr($this->response, $this->offset, $count);
        $this->offset += strlen($chunk);

        return $chunk;
    }

    public function stream_eof(): bool
    {
        return $this->offset >= strlen($this->response);
    }

    /**
     * @return array<string, int>
     */
    public function stream_stat(): array
    {
        return [];
    }
}
