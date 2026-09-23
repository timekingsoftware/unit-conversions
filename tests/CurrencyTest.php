<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use DateTimeImmutable;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use TimeKing\UnitConversions\Currency;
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
 * An exchange rate is not a physical constant, so this class cannot pin one the way LengthTest
 * pins a foot. What the contract does pin is that every class asks for its own ISO code and that
 * the rate is applied in the right direction.
 */
final class CurrencyTest extends FamilyTestCase
{
    /**
     * The rates api.frankfurter.dev served for 2020-03-13 against the dollar, so the euro was worth
     * 1 / 0.89526 dollars that day — more than a dollar, not less.
     */
    private const array RATES = [
        'AUD' => 1.5884,
        'CAD' => 1.3851,
        'CHF' => 0.94833,
        'CNY' => 6.9947,
        'EUR' => 0.89526,
        'GBP' => 0.79426,
        'JPY' => 105.86,
    ];

    protected string $family = Currency::class;

    protected string $baseUnit = 'usd';

    // A rate is served exactly as published, so only the division loses anything.
    protected float $tolerance = 1E-9;

    // -----------------

    protected function setUp(): void
    {
        parent::setUp();

        FakeExchangeRates::$rates = self::RATES;
        FakeExchangeRates::register();

        Currency::flushState();
        Currency::useDate('2020-03-13');
    }

    protected function tearDown(): void
    {
        FakeExchangeRates::restore();

        Currency::flushState();

        parent::tearDown();
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'united states dollar code' => ['usd', UnitedStatesDollar::class],
            'united states dollar name' => ['united_states_dollar', UnitedStatesDollar::class],
            'united states dollar plural' => ['united_states_dollars', UnitedStatesDollar::class],
            'australian dollar code' => ['aud', AustralianDollar::class],
            'australian dollar name' => ['australian_dollar', AustralianDollar::class],
            'australian dollar plural' => ['australian_dollars', AustralianDollar::class],
            'canadian dollar code' => ['cad', CanadianDollar::class],
            'canadian dollar name' => ['canadian_dollar', CanadianDollar::class],
            'canadian dollar plural' => ['canadian_dollars', CanadianDollar::class],
            'swiss franc code' => ['chf', SwissFranc::class],
            'swiss franc name' => ['swiss_franc', SwissFranc::class],
            'swiss franc plural' => ['swiss_francs', SwissFranc::class],
            'chinese yuan code' => ['cny', ChineseYuan::class],
            'chinese yuan name' => ['chinese_yuan', ChineseYuan::class],
            'euro code' => ['eur', Euro::class],
            'euro name' => ['euro', Euro::class],
            'euro plural' => ['euros', Euro::class],
            'british pound code' => ['gbp', BritishPound::class],
            'british pound name' => ['british_pound', BritishPound::class],
            'british pound plural' => ['british_pounds', BritishPound::class],
            'japanese yen code' => ['jpy', JapaneseYen::class],
            'japanese yen name' => ['japanese_yen', JapaneseYen::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'united states dollar' => ['usd', UnitedStatesDollar::class, 1, 1.0],
            'australian dollar' => ['aud', AustralianDollar::class, 1, 1 / self::RATES['AUD']],
            'canadian dollar' => ['cad', CanadianDollar::class, 1, 1 / self::RATES['CAD']],
            'swiss franc' => ['chf', SwissFranc::class, 1, 1 / self::RATES['CHF']],
            'chinese yuan' => ['cny', ChineseYuan::class, 1, 1 / self::RATES['CNY']],
            'euro' => ['eur', Euro::class, 1, 1 / self::RATES['EUR']],
            'british pound' => ['gbp', BritishPound::class, 1, 1 / self::RATES['GBP']],
            'japanese yen' => ['jpy', JapaneseYen::class, 1, 1 / self::RATES['JPY']],
        ];
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function unusableRates(): array
    {
        return [
            'zero' => [0],
            'negative' => [-0.89526],
            'numeric string' => ['0.89526'],
        ];
    }

    // -----------------

    public function test_asks_only_for_the_currency_being_converted(): void
    {
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertSame(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13'], FakeExchangeRates::$requests);
    }

    public function test_needs_no_rate_for_the_dollar_itself(): void
    {
        $this->assertSame(10.0, Currency::fromUnitedStatesDollar(10)->toUnitedStatesDollar()->value);
        $this->assertSame([], FakeExchangeRates::$requests);
    }

    public function test_converts_between_two_currencies_through_the_dollar(): void
    {
        // 10 euro bought 11.17 dollars on 2020-03-13, which bought 8.87 pounds.
        $this->assertUnitValue(10 / 0.89526 * 0.79426, Currency::fromEuro(10)->toBritishPound()->value);

        $this->assertCount(2, FakeExchangeRates::$requests);
    }

    public function test_reuses_a_rate_it_has_already_fetched(): void
    {
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::fromEuro(20)->toUnitedStatesDollar();

        $this->assertCount(1, FakeExchangeRates::$requests);
    }

    public function test_fetches_again_once_the_rates_are_flushed(): void
    {
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::flushRates();
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertCount(2, FakeExchangeRates::$requests);
    }

    public function test_asks_for_the_latest_rates_when_no_day_is_configured(): void
    {
        Currency::useDate(null);
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertSame(['https://api.frankfurter.dev/v2/rate/USD/EUR'], FakeExchangeRates::$requests);
    }

    public function test_accepts_a_date_object_as_well_as_a_string(): void
    {
        Currency::useDate(new DateTimeImmutable('2020-03-13 16:45:00'));
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertSame(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13'], FakeExchangeRates::$requests);
    }

    public function test_pins_a_day_only_for_the_length_of_a_callback(): void
    {
        $dollars = Currency::withDate('2021-01-04', fn () => Currency::fromEuro(10)->toUnitedStatesDollar());
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertUnitValue(10 / self::RATES['EUR'], $dollars->value);
        $this->assertSame([
            'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2021-01-04',
            'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13',
        ], FakeExchangeRates::$requests);
    }

    public function test_puts_the_previous_day_back_when_the_callback_throws(): void
    {
        try {
            Currency::withDate('2021-01-04', fn () => throw new LogicException('The callback failed.'));
        } catch (LogicException $exception) {
            $this->assertSame('The callback failed.', $exception->getMessage());
        }

        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertSame(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13'], FakeExchangeRates::$requests);
    }

    // Flushed twice, because going back to the latest rates alone would refetch under a new key anyway.
    public function test_forgets_the_pinned_day_and_the_fetched_rates_when_the_state_is_flushed(): void
    {
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::flushState();
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::flushState();
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->assertSame([
            'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13',
            'https://api.frankfurter.dev/v2/rate/USD/EUR',
            'https://api.frankfurter.dev/v2/rate/USD/EUR',
        ], FakeExchangeRates::$requests);
    }

    public function test_throws_when_the_rate_cannot_be_fetched(): void
    {
        FakeExchangeRates::$fails = true;

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('Could not fetch the EUR exchange rate for 2020-03-13.');

        // A failed stream makes file_get_contents warn, and PHPUnit reports that warning even though
        // the call suppresses it, so its handler steps aside for the length of the call.
        set_error_handler(static fn (): bool => true);

        try {
            Currency::fromEuro(10)->toUnitedStatesDollar();
        } finally {
            restore_error_handler();
        }
    }

    public function test_throws_when_the_response_carries_no_rate(): void
    {
        FakeExchangeRates::$rates = [];

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('The EUR exchange rate for 2020-03-13 could not be read.');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    #[DataProvider('unusableRates')]
    public function test_throws_when_the_response_carries_an_unusable_rate(mixed $rate): void
    {
        FakeExchangeRates::$rates = ['EUR' => $rate];

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('The EUR exchange rate for 2020-03-13 could not be read.');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    // JSON has no separate float type, so a whole-number rate can arrive as an integer.
    public function test_accepts_a_rate_served_as_a_whole_number(): void
    {
        FakeExchangeRates::$rates = ['JPY' => 105];

        $this->assertSame(105.0, Currency::fromUnitedStatesDollar(1)->toJapaneseYen()->value);
    }

    // The ISO code doubles as the symbol, so a formatted amount cannot be read as the wrong dollar.
    public function test_formats_an_amount_with_its_currency_code(): void
    {
        $this->assertSame('1,234.50 EUR', Currency::fromEuro(1234.5)->format(locale: 'en'));
        $this->assertSame('1,234.50 AUD', Currency::fromAustralianDollar(1234.5)->format(locale: 'en'));

        // The yen has no minor unit, so its precision is zero rather than the usual two.
        $this->assertSame('1,235 JPY', Currency::fromJapaneseYen(1234.7)->format(locale: 'en'));
    }
}
