<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use Closure;
use DateMalformedStringException;
use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use TimeKing\UnitConversions\Currency;
use TimeKing\UnitConversions\Currency\AustralianDollar;
use TimeKing\UnitConversions\Currency\BrazilianReal;
use TimeKing\UnitConversions\Currency\BritishPound;
use TimeKing\UnitConversions\Currency\CanadianDollar;
use TimeKing\UnitConversions\Currency\ChineseYuan;
use TimeKing\UnitConversions\Currency\CzechKoruna;
use TimeKing\UnitConversions\Currency\DanishKrone;
use TimeKing\UnitConversions\Currency\Euro;
use TimeKing\UnitConversions\Currency\Gold;
use TimeKing\UnitConversions\Currency\HongKongDollar;
use TimeKing\UnitConversions\Currency\HungarianForint;
use TimeKing\UnitConversions\Currency\IcelandicKrona;
use TimeKing\UnitConversions\Currency\IndianRupee;
use TimeKing\UnitConversions\Currency\IndonesianRupiah;
use TimeKing\UnitConversions\Currency\IsraeliNewShekel;
use TimeKing\UnitConversions\Currency\JapaneseYen;
use TimeKing\UnitConversions\Currency\MalaysianRinggit;
use TimeKing\UnitConversions\Currency\MexicanPeso;
use TimeKing\UnitConversions\Currency\NewTaiwanDollar;
use TimeKing\UnitConversions\Currency\NewZealandDollar;
use TimeKing\UnitConversions\Currency\NorwegianKrone;
use TimeKing\UnitConversions\Currency\Palladium;
use TimeKing\UnitConversions\Currency\PhilippinePeso;
use TimeKing\UnitConversions\Currency\Platinum;
use TimeKing\UnitConversions\Currency\PolishZloty;
use TimeKing\UnitConversions\Currency\RomanianLeu;
use TimeKing\UnitConversions\Currency\Silver;
use TimeKing\UnitConversions\Currency\SingaporeDollar;
use TimeKing\UnitConversions\Currency\SouthAfricanRand;
use TimeKing\UnitConversions\Currency\SouthKoreanWon;
use TimeKing\UnitConversions\Currency\SwedishKrona;
use TimeKing\UnitConversions\Currency\SwissFranc;
use TimeKing\UnitConversions\Currency\ThaiBaht;
use TimeKing\UnitConversions\Currency\TurkishLira;
use TimeKing\UnitConversions\Currency\UnitedStatesDollar;
use TimeKing\UnitConversions\Exceptions\ExchangeRateException;
use TimeKing\UnitConversions\Exceptions\UnitConversionException;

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
        'BRL' => 4.7734,
        'CAD' => 1.3851,
        'CHF' => 0.94833,
        'CNY' => 6.9947,
        'CZK' => 23.327,
        'DKK' => 6.6949,
        'EUR' => 0.89526,
        'GBP' => 0.79426,
        'HKD' => 7.7817,
        'HUF' => 303.07,
        'IDR' => 14687,
        'ILS' => 3.6547,
        'INR' => 74.014,
        'ISK' => 134.09,
        'JPY' => 105.86,
        'KRW' => 1212.49,
        'MXN' => 21.689,
        'MYR' => 4.2779,
        'NOK' => 10.0317,
        'NZD' => 1.6274,
        'PHP' => 50.89,
        'PLN' => 3.9018,
        'RON' => 4.3088,
        'SEK' => 9.7096,
        'SGD' => 1.4084,
        'THB' => 31.812,
        'TRY' => 6.2723,
        'TWD' => 30.178,
        // The precious metals are served as dollars per troy ounce, and kept here the same way round as the rest.
        'XAG' => 1 / 16.2756,
        'XAU' => 1 / 1589.76,
        'XPD' => 1 / 2074.79,
        'XPT' => 1 / 830.34,
        'ZAR' => 16.2826,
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
        Currency::resolveRatesUsing(null);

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
            'brazilian real code' => ['brl', BrazilianReal::class],
            'brazilian real name' => ['brazilian_real', BrazilianReal::class],
            'brazilian real plural' => ['brazilian_reais', BrazilianReal::class],
            'canadian dollar code' => ['cad', CanadianDollar::class],
            'canadian dollar name' => ['canadian_dollar', CanadianDollar::class],
            'canadian dollar plural' => ['canadian_dollars', CanadianDollar::class],
            'swiss franc code' => ['chf', SwissFranc::class],
            'swiss franc name' => ['swiss_franc', SwissFranc::class],
            'swiss franc plural' => ['swiss_francs', SwissFranc::class],
            'chinese yuan code' => ['cny', ChineseYuan::class],
            'chinese yuan name' => ['chinese_yuan', ChineseYuan::class],
            'czech koruna code' => ['czk', CzechKoruna::class],
            'czech koruna name' => ['czech_koruna', CzechKoruna::class],
            'czech koruna plural' => ['czech_korunas', CzechKoruna::class],
            'danish krone code' => ['dkk', DanishKrone::class],
            'danish krone name' => ['danish_krone', DanishKrone::class],
            'danish krone plural' => ['danish_kroner', DanishKrone::class],
            'euro code' => ['eur', Euro::class],
            'euro name' => ['euro', Euro::class],
            'euro plural' => ['euros', Euro::class],
            'british pound code' => ['gbp', BritishPound::class],
            'british pound name' => ['british_pound', BritishPound::class],
            'british pound plural' => ['british_pounds', BritishPound::class],
            'hong kong dollar code' => ['hkd', HongKongDollar::class],
            'hong kong dollar name' => ['hong_kong_dollar', HongKongDollar::class],
            'hong kong dollar plural' => ['hong_kong_dollars', HongKongDollar::class],
            'hungarian forint code' => ['huf', HungarianForint::class],
            'hungarian forint name' => ['hungarian_forint', HungarianForint::class],
            'hungarian forint plural' => ['hungarian_forints', HungarianForint::class],
            'indonesian rupiah code' => ['idr', IndonesianRupiah::class],
            'indonesian rupiah name' => ['indonesian_rupiah', IndonesianRupiah::class],
            'israeli new shekel code' => ['ils', IsraeliNewShekel::class],
            'israeli new shekel name' => ['israeli_new_shekel', IsraeliNewShekel::class],
            'israeli new shekel plural' => ['israeli_new_shekels', IsraeliNewShekel::class],
            'indian rupee code' => ['inr', IndianRupee::class],
            'indian rupee name' => ['indian_rupee', IndianRupee::class],
            'indian rupee plural' => ['indian_rupees', IndianRupee::class],
            'icelandic krona code' => ['isk', IcelandicKrona::class],
            'icelandic krona name' => ['icelandic_krona', IcelandicKrona::class],
            'icelandic krona plural' => ['icelandic_kronur', IcelandicKrona::class],
            'japanese yen code' => ['jpy', JapaneseYen::class],
            'japanese yen name' => ['japanese_yen', JapaneseYen::class],
            'south korean won code' => ['krw', SouthKoreanWon::class],
            'south korean won name' => ['south_korean_won', SouthKoreanWon::class],
            'mexican peso code' => ['mxn', MexicanPeso::class],
            'mexican peso name' => ['mexican_peso', MexicanPeso::class],
            'mexican peso plural' => ['mexican_pesos', MexicanPeso::class],
            'malaysian ringgit code' => ['myr', MalaysianRinggit::class],
            'malaysian ringgit name' => ['malaysian_ringgit', MalaysianRinggit::class],
            'norwegian krone code' => ['nok', NorwegianKrone::class],
            'norwegian krone name' => ['norwegian_krone', NorwegianKrone::class],
            'norwegian krone plural' => ['norwegian_kroner', NorwegianKrone::class],
            'new zealand dollar code' => ['nzd', NewZealandDollar::class],
            'new zealand dollar name' => ['new_zealand_dollar', NewZealandDollar::class],
            'new zealand dollar plural' => ['new_zealand_dollars', NewZealandDollar::class],
            'philippine peso code' => ['php', PhilippinePeso::class],
            'philippine peso name' => ['philippine_peso', PhilippinePeso::class],
            'philippine peso plural' => ['philippine_pesos', PhilippinePeso::class],
            'polish zloty code' => ['pln', PolishZloty::class],
            'polish zloty name' => ['polish_zloty', PolishZloty::class],
            'polish zloty plural' => ['polish_zlotys', PolishZloty::class],
            'romanian leu code' => ['ron', RomanianLeu::class],
            'romanian leu name' => ['romanian_leu', RomanianLeu::class],
            'romanian leu plural' => ['romanian_lei', RomanianLeu::class],
            'swedish krona code' => ['sek', SwedishKrona::class],
            'swedish krona name' => ['swedish_krona', SwedishKrona::class],
            'swedish krona plural' => ['swedish_kronor', SwedishKrona::class],
            'singapore dollar code' => ['sgd', SingaporeDollar::class],
            'singapore dollar name' => ['singapore_dollar', SingaporeDollar::class],
            'singapore dollar plural' => ['singapore_dollars', SingaporeDollar::class],
            'thai baht code' => ['thb', ThaiBaht::class],
            'thai baht name' => ['thai_baht', ThaiBaht::class],
            'turkish lira code' => ['try', TurkishLira::class],
            'turkish lira name' => ['turkish_lira', TurkishLira::class],
            'turkish lira plural' => ['turkish_liras', TurkishLira::class],
            'new taiwan dollar code' => ['twd', NewTaiwanDollar::class],
            'new taiwan dollar name' => ['new_taiwan_dollar', NewTaiwanDollar::class],
            'new taiwan dollar plural' => ['new_taiwan_dollars', NewTaiwanDollar::class],
            'silver code' => ['xag', Silver::class],
            'silver name' => ['silver', Silver::class],
            'gold code' => ['xau', Gold::class],
            'gold name' => ['gold', Gold::class],
            'palladium code' => ['xpd', Palladium::class],
            'palladium name' => ['palladium', Palladium::class],
            'platinum code' => ['xpt', Platinum::class],
            'platinum name' => ['platinum', Platinum::class],
            'south african rand code' => ['zar', SouthAfricanRand::class],
            'south african rand name' => ['south_african_rand', SouthAfricanRand::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'united states dollar' => ['usd', UnitedStatesDollar::class, 1, 1.0],
            'australian dollar' => ['aud', AustralianDollar::class, 1, 1 / self::RATES['AUD']],
            'brazilian real' => ['brl', BrazilianReal::class, 1, 1 / self::RATES['BRL']],
            'canadian dollar' => ['cad', CanadianDollar::class, 1, 1 / self::RATES['CAD']],
            'swiss franc' => ['chf', SwissFranc::class, 1, 1 / self::RATES['CHF']],
            'chinese yuan' => ['cny', ChineseYuan::class, 1, 1 / self::RATES['CNY']],
            'czech koruna' => ['czk', CzechKoruna::class, 1, 1 / self::RATES['CZK']],
            'danish krone' => ['dkk', DanishKrone::class, 1, 1 / self::RATES['DKK']],
            'euro' => ['eur', Euro::class, 1, 1 / self::RATES['EUR']],
            'british pound' => ['gbp', BritishPound::class, 1, 1 / self::RATES['GBP']],
            'hong kong dollar' => ['hkd', HongKongDollar::class, 1, 1 / self::RATES['HKD']],
            'hungarian forint' => ['huf', HungarianForint::class, 1, 1 / self::RATES['HUF']],
            'indonesian rupiah' => ['idr', IndonesianRupiah::class, 1, 1 / self::RATES['IDR']],
            'israeli new shekel' => ['ils', IsraeliNewShekel::class, 1, 1 / self::RATES['ILS']],
            'indian rupee' => ['inr', IndianRupee::class, 1, 1 / self::RATES['INR']],
            'icelandic krona' => ['isk', IcelandicKrona::class, 1, 1 / self::RATES['ISK']],
            'japanese yen' => ['jpy', JapaneseYen::class, 1, 1 / self::RATES['JPY']],
            'south korean won' => ['krw', SouthKoreanWon::class, 1, 1 / self::RATES['KRW']],
            'mexican peso' => ['mxn', MexicanPeso::class, 1, 1 / self::RATES['MXN']],
            'malaysian ringgit' => ['myr', MalaysianRinggit::class, 1, 1 / self::RATES['MYR']],
            'norwegian krone' => ['nok', NorwegianKrone::class, 1, 1 / self::RATES['NOK']],
            'new zealand dollar' => ['nzd', NewZealandDollar::class, 1, 1 / self::RATES['NZD']],
            'philippine peso' => ['php', PhilippinePeso::class, 1, 1 / self::RATES['PHP']],
            'polish zloty' => ['pln', PolishZloty::class, 1, 1 / self::RATES['PLN']],
            'romanian leu' => ['ron', RomanianLeu::class, 1, 1 / self::RATES['RON']],
            'swedish krona' => ['sek', SwedishKrona::class, 1, 1 / self::RATES['SEK']],
            'singapore dollar' => ['sgd', SingaporeDollar::class, 1, 1 / self::RATES['SGD']],
            'thai baht' => ['thb', ThaiBaht::class, 1, 1 / self::RATES['THB']],
            'turkish lira' => ['try', TurkishLira::class, 1, 1 / self::RATES['TRY']],
            'new taiwan dollar' => ['twd', NewTaiwanDollar::class, 1, 1 / self::RATES['TWD']],
            'silver' => ['xag', Silver::class, 1, 1 / self::RATES['XAG']],
            'gold' => ['xau', Gold::class, 1, 1 / self::RATES['XAU']],
            'palladium' => ['xpd', Palladium::class, 1, 1 / self::RATES['XPD']],
            'platinum' => ['xpt', Platinum::class, 1, 1 / self::RATES['XPT']],
            'south african rand' => ['zar', SouthAfricanRand::class, 1, 1 / self::RATES['ZAR']],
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

    /**
     * @return array<string, array{mixed}>
     */
    public static function unusableResolvedRates(): array
    {
        return [
            'zero' => [0],
            'negative' => [-0.5],
            'not a number' => ['0.5 EUR'],
            'nothing' => [null],
            'NaN' => [NAN],
            'infinite' => [INF],
            'too large for a float' => ['1e400'],
        ];
    }

    /**
     * @return array<string, array{array<string, float|int|array<string, float|int>>}>
     */
    public static function unusableFakes(): array
    {
        return [
            'zero' => [['EUR' => 0]],
            'negative on one day' => [['EUR' => ['2020-03-13' => 0.9, '2020-03-14' => -0.9]]],
            'NaN' => [['EUR' => NAN]],
            'infinite' => [['EUR' => INF]],
        ];
    }

    /**
     * Each run after the euro was converted on 2020-03-13, and nothing else.
     *
     * @return array<string, array{Closure(): void, string}>
     */
    public static function failingAssertions(): array
    {
        return [
            'fetched' => [fn () => Currency::assertFetched('GBP'), 'GBP was not fetched. Fetched: EUR on 2020-03-13.'],
            'fetched on a day' => [fn () => Currency::assertFetched('EUR', 'latest'), 'EUR at the latest rates was not fetched.'],
            'not fetched' => [fn () => Currency::assertNotFetched('EUR'), 'EUR was fetched.'],
            'nothing fetched' => [fn () => Currency::assertNothingFetched(), 'Nothing should have been fetched. Fetched: EUR on 2020-03-13.'],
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

    // Through the dollar, 10 euro would come back as 10 / 0.89526 * 0.89526, after fetching the rate.
    public function test_needs_no_rate_to_convert_a_currency_to_itself(): void
    {
        $this->assertSame(10.1, Currency::fromEuro(10.1)->toEuro()->value);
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

    // The warning PHP raises for the failed request is what says why, so it ends up in the message.
    public function test_throws_when_the_rate_cannot_be_fetched(): void
    {
        FakeExchangeRates::$fails = true;

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageMatches('/^Could not fetch the EUR exchange rate for 2020-03-13: file_get_contents\(.*\): Failed to open stream/');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    // While the feed is down, each conversion would otherwise wait out a timeout of its own.
    public function test_remembers_a_failed_fetch_until_the_rates_are_flushed(): void
    {
        FakeExchangeRates::$fails = true;

        $first = $this->failureOf(fn () => Currency::fromEuro(10)->toUnitedStatesDollar());
        $second = $this->failureOf(fn () => Currency::fromEuro(20)->toUnitedStatesDollar());

        $this->assertSame($first, $second);
        $this->assertCount(1, FakeExchangeRates::$requests);

        Currency::flushRates();
        $this->failureOf(fn () => Currency::fromEuro(10)->toUnitedStatesDollar());

        $this->assertCount(2, FakeExchangeRates::$requests);
    }

    public function test_names_the_latest_rates_when_no_day_is_pinned(): void
    {
        FakeExchangeRates::$fails = true;
        Currency::useDate(null);

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageMatches('/^Could not fetch the latest EUR exchange rate: /');

        Currency::fromEuro(10)->toUnitedStatesDollar();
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

    // The feed answers a day without a rate of its own with the most recent one before it.
    public function test_throws_when_the_rate_is_for_another_day(): void
    {
        FakeExchangeRates::$answersFor = '2020-03-12';

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('No EUR exchange rate was published for 2020-03-13.');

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

        // A troy ounce of a precious metal is worth so much that it shows four.
        $this->assertSame('2.3205 XAU', Currency::fromGold(2.32051)->format(locale: 'en'));
    }

    // intl names a currency by its code, so naming one asks the feed for nothing.
    public function test_formats_an_amount_with_its_currency_name(): void
    {
        $this->assertSame('1,234.50 euros', Currency::fromEuro(1234.5)->formatLong(locale: 'en'));
        $this->assertSame('1.234,50 euro', Currency::fromEuro(1234.5)->formatLong(locale: 'nl'));
        $this->assertSame('1,235 Japanese yen', Currency::fromJapaneseYen(1234.7)->formatLong(locale: 'en'));
        $this->assertSame([], FakeExchangeRates::$requests);
    }

    // Per dollar, the feed rounds gold to 0.00023 troy ounces, two digits; per ounce it serves 1589.76.
    public function test_asks_for_a_precious_metal_in_dollars_per_troy_ounce(): void
    {
        $this->assertUnitValue(1589.76, Currency::fromGold(1)->toUnitedStatesDollar()->value);
        $this->assertSame(['https://api.frankfurter.dev/v2/rate/XAU/USD?date=2020-03-13'], FakeExchangeRates::$requests);
    }

    // -----------------

    // A resolver stands in front of the feed, so what it gives is the rate, and the feed is not asked.
    public function test_converts_at_the_rate_a_resolver_gives(): void
    {
        $asked = [];

        Currency::resolveRatesUsing(function (string $code, string $date) use (&$asked): float {
            $asked[] = [$code, $date];

            return 0.5;
        });

        $this->assertSame(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        Currency::withDate(null, fn () => Currency::fromEuro(10)->toUnitedStatesDollar());

        $this->assertSame([['EUR', '2020-03-13'], ['EUR', 'latest']], $asked);
        $this->assertSame([], FakeExchangeRates::$requests);
    }

    // What the fetch gives is quoted per dollar, so a precious metal comes back the right way round.
    public function test_hands_the_resolver_a_fetch_from_the_feed(): void
    {
        Currency::resolveRatesUsing(fn (string $code, string $date, Closure $fetch): float => $fetch());

        $this->assertUnitValue(10 / self::RATES['EUR'], Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        $this->assertUnitValue(1589.76, Currency::fromGold(1)->toUnitedStatesDollar()->value);
        $this->assertSame([
            'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13',
            'https://api.frankfurter.dev/v2/rate/XAU/USD?date=2020-03-13',
        ], FakeExchangeRates::$requests);
    }

    public function test_asks_the_resolver_once_per_currency_and_day(): void
    {
        $calls = 0;

        Currency::resolveRatesUsing(function () use (&$calls): float {
            $calls++;

            return 0.5;
        });

        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::fromEuro(20)->toUnitedStatesDollar();

        $this->assertSame(1, $calls);
    }

    // Laravel's Redis cache store, for one, hands a number back as a string.
    public function test_accepts_a_resolved_rate_given_as_a_numeric_string(): void
    {
        Currency::resolveRatesUsing(fn (): string => '0.5');

        $this->assertSame(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
    }

    #[DataProvider('unusableResolvedRates')]
    public function test_refuses_a_resolved_rate_that_is_not_a_number_above_zero(mixed $rate): void
    {
        Currency::resolveRatesUsing(fn (): mixed => $rate);

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('The rate resolver gave no usable rate for EUR on 2020-03-13.');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    // A test's rates are the fake's alone, and must never end up in an app's cache.
    public function test_leaves_the_resolver_out_while_faked(): void
    {
        Currency::resolveRatesUsing(fn (): float => 0.5);
        Currency::fake(['EUR' => 0.9]);

        $this->assertUnitValue(10.0, Currency::fromEuro(9)->toUnitedStatesDollar()->value);
    }

    // A resolver is set once as an app boots, while the state is flushed as each request or job starts.
    public function test_keeps_the_resolver_when_the_state_is_flushed(): void
    {
        Currency::resolveRatesUsing(fn (): float => 0.5);
        Currency::flushState();

        $this->assertSame(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        $this->assertSame([], FakeExchangeRates::$requests);
    }

    // The rates the old resolver gave are forgotten with it.
    public function test_goes_back_to_the_feed_once_the_resolver_is_removed(): void
    {
        Currency::resolveRatesUsing(fn (): float => 0.5);
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::resolveRatesUsing(null);

        $this->assertUnitValue(10 / self::RATES['EUR'], Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        $this->assertCount(1, FakeExchangeRates::$requests);
    }

    // -----------------

    // A faked rate is quoted like the feed's: 0.9 euro to the dollar makes 9 euro worth 10 dollars.
    public function test_converts_at_a_faked_rate_without_reaching_the_feed(): void
    {
        Currency::fake(['EUR' => 0.9]);

        $this->assertUnitValue(10.0, Currency::fromEuro(9)->toUnitedStatesDollar()->value);
        $this->assertSame([], FakeExchangeRates::$requests);
    }

    public function test_uses_a_single_faked_rate_on_every_day(): void
    {
        Currency::fake(['EUR' => 0.5]);

        $this->assertUnitValue(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        $this->assertUnitValue(20.0, Currency::withDate('2021-01-04', fn () => Currency::fromEuro(10)->toUnitedStatesDollar())->value);
        $this->assertUnitValue(20.0, Currency::withDate(null, fn () => Currency::fromEuro(10)->toUnitedStatesDollar())->value);
    }

    public function test_uses_faked_rates_per_day_only_on_the_days_they_list(): void
    {
        Currency::fake(['GBP' => ['2020-03-13' => 0.8, 'latest' => 0.5]]);

        $this->assertUnitValue(10.0, Currency::fromBritishPound(8)->toUnitedStatesDollar()->value);
        $this->assertUnitValue(16.0, Currency::withDate(null, fn () => Currency::fromBritishPound(8)->toUnitedStatesDollar())->value);

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('No GBP exchange rate was faked for 2020-03-14.');

        Currency::withDate('2020-03-14', fn () => Currency::fromBritishPound(8)->toUnitedStatesDollar());
    }

    // The feed would serve this rate, so the message is what shows the conversion never reached it.
    // A day is read the way useDate() reads one, so it matches however it is written.
    public function test_matches_a_faked_day_however_it_is_written(): void
    {
        Currency::fake(['GBP' => ['13 March 2020' => 0.8, '2020-3-14' => 0.5]]);

        $this->assertUnitValue(10.0, Currency::fromBritishPound(8)->toUnitedStatesDollar()->value);
        $this->assertUnitValue(16.0, Currency::withDate('2020-03-14', fn () => Currency::fromBritishPound(8)->toUnitedStatesDollar())->value);

        Currency::assertFetched('GBP', '2020-3-13');
        Currency::assertNotFetched('GBP', 'March 15, 2020');
    }

    public function test_refuses_a_faked_day_it_cannot_read(): void
    {
        $this->expectException(DateMalformedStringException::class);

        Currency::fake(['EUR' => ['someday' => 0.9]]);
    }

    // Caught the way an app would, which PHPStan only accepts because Currency declares the exception
    // on its magic methods.
    public function test_throws_for_a_currency_the_fake_has_no_rate_for(): void
    {
        Currency::fake();

        try {
            Currency::fromEuro(10)->toUnitedStatesDollar();
            $this->fail('Converting a currency the fake has no rate for should throw.');
        } catch (ExchangeRateException $exception) {
            $this->assertSame('No EUR exchange rate was faked for 2020-03-13.', $exception->getMessage());
        }

        $this->assertSame([], FakeExchangeRates::$requests);
    }

    // A missing rate is a failure at runtime rather than a wrong argument, unlike the unit exceptions.
    public function test_throws_a_rate_exception_an_app_can_catch_with_the_others_or_by_kind(): void
    {
        Currency::fake();

        try {
            Currency::fromEuro(10)->toUnitedStatesDollar();
            $this->fail('Converting a currency the fake has no rate for should throw.');
        } catch (UnitConversionException $exception) {
            $this->assertInstanceOf(RuntimeException::class, $exception);
        }
    }

    public function test_names_the_latest_rates_when_the_fake_has_none(): void
    {
        Currency::fake();
        Currency::useDate(null);

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('No latest EUR exchange rate was faked.');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    public function test_accepts_faked_currency_codes_in_any_case(): void
    {
        Currency::fake(['eur' => 0.5]);

        $this->assertUnitValue(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
    }

    /**
     * @param  array<string, float|int|array<string, float|int>>  $rates
     */
    #[DataProvider('unusableFakes')]
    public function test_refuses_a_faked_rate_that_is_not_a_finite_number_above_zero(array $rates): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('The faked EUR exchange rate has to be a finite number above zero.');

        Currency::fake($rates);
    }

    public function test_forgets_the_rates_fetched_before_it_was_faked(): void
    {
        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::fake(['EUR' => 0.5]);

        $this->assertUnitValue(20.0, Currency::fromEuro(10)->toUnitedStatesDollar()->value);
    }

    public function test_replaces_an_earlier_fake(): void
    {
        Currency::fake(['EUR' => 0.5]);
        Currency::fake(['GBP' => 0.8]);

        $this->expectException(ExchangeRateException::class);
        $this->expectExceptionMessageIs('No EUR exchange rate was faked for 2020-03-13.');

        Currency::fromEuro(10)->toUnitedStatesDollar();
    }

    public function test_stops_faking_once_the_state_is_flushed(): void
    {
        Currency::fake(['EUR' => 0.5]);
        Currency::flushState();
        Currency::useDate('2020-03-13');

        $this->assertUnitValue(10 / self::RATES['EUR'], Currency::fromEuro(10)->toUnitedStatesDollar()->value);
        $this->assertCount(1, FakeExchangeRates::$requests);
    }

    public function test_asserts_which_rates_were_fetched(): void
    {
        Currency::fake(['EUR' => 0.9, 'GBP' => 0.8]);

        Currency::fromEuro(10)->toUnitedStatesDollar();
        Currency::withDate(null, fn () => Currency::fromEuro(10)->toUnitedStatesDollar());

        Currency::assertFetched('EUR');
        Currency::assertFetched('eur', '2020-03-13');
        Currency::assertFetched('EUR', 'latest');
        Currency::assertNotFetched('GBP');
        Currency::assertNotFetched('EUR', '2021-01-04');
    }

    public function test_asserts_that_nothing_was_fetched(): void
    {
        Currency::fake(['EUR' => 0.9]);

        Currency::assertNothingFetched();
    }

    /**
     * @param  Closure(): void  $assertion
     */
    #[DataProvider('failingAssertions')]
    public function test_fails_an_assertion_that_does_not_hold(Closure $assertion, string $message): void
    {
        Currency::fake(['EUR' => 0.9]);
        Currency::fromEuro(10)->toUnitedStatesDollar();

        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessageIsOrContains($message);

        $assertion();
    }

    // A price times a quantity stays in its own currency, so there is no rate to ask for.
    public function test_multiplies_an_amount_without_a_rate(): void
    {
        Currency::fake();

        $this->assertSame(7.5, Currency::fromEuro(2.5)->multiply(3)->value);

        Currency::assertNothingFetched();
    }

    // Comparing two currencies converts, so it asks for rates like any conversion.
    public function test_compares_amounts_at_their_rates(): void
    {
        Currency::fake(['EUR' => 0.9, 'GBP' => 0.8]);

        $this->assertTrue(Currency::fromEuro(9)->isEqualTo(Currency::fromUnitedStatesDollar(10)));
        $this->assertTrue(Currency::fromBritishPound(9)->isGreaterThan(Currency::fromEuro(9)));

        Currency::assertFetched('GBP', '2020-03-13');
    }

    // A rate would scale both sides alike, so a feed that is down must not stop it.
    public function test_compares_amounts_in_one_currency_without_a_rate(): void
    {
        Currency::fake();

        $this->assertTrue(Currency::fromEuro(5)->isGreaterThan(Currency::fromEuro(3)));
        $this->assertTrue(Currency::fromEuro(5)->isEqualTo(5));
        $this->assertEquals(Currency::fromEuro(5), Currency::max(Currency::fromEuro(3), Currency::fromEuro(5)));

        Currency::assertNothingFetched();
    }

    public function test_divides_amounts_in_one_currency_without_a_rate(): void
    {
        Currency::fake();

        $this->assertSame(2.0, Currency::fromEuro(6)->divide(Currency::fromEuro(3)));

        Currency::assertNothingFetched();
    }

    // Without a fake nothing is recorded, so an assertion would pass or fail for the wrong reason.
    public function test_refuses_to_assert_without_a_fake(): void
    {
        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessageIsOrContains('Currency::fake() has to be called before its rates can be asserted.');

        Currency::assertNothingFetched();
    }

    // -----------------

    /**
     * The message of the rate exception the conversion throws, failing the test if it throws none.
     */
    private function failureOf(Closure $conversion): string
    {
        try {
            $conversion();
        } catch (ExchangeRateException $exception) {
            return $exception->getMessage();
        }

        $this->fail('The conversion should have thrown an ExchangeRateException.');
    }
}
