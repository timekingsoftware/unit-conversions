<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

/**
 * A stream wrapper standing in for api.frankfurter.dev, registered over `https` for the length of
 * a test so the exchange rate path is covered without a request leaving the machine.
 *
 * It serves the rate for the code named at the end of the URL's path and nothing else, so a test
 * can assert that a conversion fetched the currency it was supposed to. A code that is not in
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

        $code = basename((string) parse_url($path, PHP_URL_PATH));
        $rate = self::$rates[$code] ?? null;
        parse_str((string) parse_url($path, PHP_URL_QUERY), $query);

        $this->response = (string) json_encode($rate === null ? [] : ['date' => self::$answersFor ?? $query['date'] ?? null, 'rate' => $rate]);

        return true;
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
