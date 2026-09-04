<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

/**
 * A stream wrapper standing in for api.frankfurter.dev, registered over `https` for the length of
 * a test so the exchange rate path is covered without a request leaving the machine.
 *
 * It serves whatever is in `$rates`, but only the code the URL asks for, so a test can assert
 * that a conversion fetched the currency it was supposed to and nothing else.
 */
final class FakeExchangeRates
{
    /**
     * The rates available to serve, by currency code.
     *
     * @var array<string, float>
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

        parse_str((string) parse_url($path, PHP_URL_QUERY), $query);
        $code = is_string($query['symbols'] ?? null) ? $query['symbols'] : '';

        $this->response = (string) json_encode(['rates' => array_intersect_key(self::$rates, [$code => null])]);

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
