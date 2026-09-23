<?php

declare(strict_types=1);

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
use TimeKing\UnitConversions\Tests\FakeExchangeRates;

/*
 * An exchange rate is not a physical constant, so this file cannot pin one the way LengthTest
 * pins a foot. What the contract below does pin is that every class asks for its own ISO code
 * and that the rate is applied in the right direction.
 *
 * These are the rates api.frankfurter.dev served for 2020-03-13 against the dollar, so the euro
 * was worth 1 / 0.89526 dollars that day — more than a dollar, not less.
 */
$rates = [
    'AUD' => 1.5884,
    'CAD' => 1.3851,
    'CHF' => 0.94833,
    'CNY' => 6.9947,
    'EUR' => 0.89526,
    'GBP' => 0.79426,
    'JPY' => 105.86,
];

beforeEach(function () use ($rates) {
    FakeExchangeRates::$rates = $rates;
    FakeExchangeRates::register();

    Currency::flushState();
    Currency::useDate('2020-03-13');
});

afterEach(function () {
    FakeExchangeRates::restore();

    Currency::flushState();
});

familyContract(
    family: Currency::class,
    baseUnit: 'usd',
    identifiers: [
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
    ],
    conversions: [
        'united states dollar' => ['usd', UnitedStatesDollar::class, 1, 1.0],
        'australian dollar' => ['aud', AustralianDollar::class, 1, 1 / $rates['AUD']],
        'canadian dollar' => ['cad', CanadianDollar::class, 1, 1 / $rates['CAD']],
        'swiss franc' => ['chf', SwissFranc::class, 1, 1 / $rates['CHF']],
        'chinese yuan' => ['cny', ChineseYuan::class, 1, 1 / $rates['CNY']],
        'euro' => ['eur', Euro::class, 1, 1 / $rates['EUR']],
        'british pound' => ['gbp', BritishPound::class, 1, 1 / $rates['GBP']],
        'japanese yen' => ['jpy', JapaneseYen::class, 1, 1 / $rates['JPY']],
    ],
    // A rate is served exactly as published, so only the division loses anything.
    tolerance: 1E-9,
);

it('asks only for the currency being converted', function () {
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toBe(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13']);
});

it('needs no rate for the dollar itself', function () {
    expect(Currency::fromUnitedStatesDollar(10)->toUnitedStatesDollar()->value)->toBe(10.0);
    expect(FakeExchangeRates::$requests)->toBeEmpty();
});

it('converts between two currencies through the dollar', function () {
    // 10 euro bought 11.17 dollars on 2020-03-13, which bought 8.87 pounds.
    expectUnitValue(Currency::fromEuro(10)->toBritishPound()->value, 10 / 0.89526 * 0.79426, 1E-9);

    expect(FakeExchangeRates::$requests)->toHaveCount(2);
});

it('reuses a rate it has already fetched', function () {
    Currency::fromEuro(10)->toUnitedStatesDollar();
    Currency::fromEuro(20)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toHaveCount(1);
});

it('fetches again once the rates are flushed', function () {
    Currency::fromEuro(10)->toUnitedStatesDollar();
    Currency::flushRates();
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toHaveCount(2);
});

it('asks for the latest rates when no day is configured', function () {
    Currency::useDate(null);
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toBe(['https://api.frankfurter.dev/v2/rate/USD/EUR']);
});

it('accepts a date object as well as a string', function () {
    Currency::useDate(new DateTimeImmutable('2020-03-13 16:45:00'));
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toBe(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13']);
});

it('pins a day only for the length of a callback', function () use ($rates) {
    $dollars = Currency::withDate('2021-01-04', fn () => Currency::fromEuro(10)->toUnitedStatesDollar());
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expectUnitValue($dollars->value, 10 / $rates['EUR'], 1E-9);
    expect(FakeExchangeRates::$requests)->toBe([
        'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2021-01-04',
        'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13',
    ]);
});

it('puts the previous day back when the callback throws', function () {
    expect(fn () => Currency::withDate('2021-01-04', fn () => throw new RuntimeException))->toThrow(RuntimeException::class);

    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toBe(['https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13']);
});

// Flushed twice, because going back to the latest rates alone would refetch under a new key anyway.
it('forgets the pinned day and the fetched rates when the state is flushed', function () {
    Currency::fromEuro(10)->toUnitedStatesDollar();
    Currency::flushState();
    Currency::fromEuro(10)->toUnitedStatesDollar();
    Currency::flushState();
    Currency::fromEuro(10)->toUnitedStatesDollar();

    expect(FakeExchangeRates::$requests)->toBe([
        'https://api.frankfurter.dev/v2/rate/USD/EUR?date=2020-03-13',
        'https://api.frankfurter.dev/v2/rate/USD/EUR',
        'https://api.frankfurter.dev/v2/rate/USD/EUR',
    ]);
});

it('throws when the rate cannot be fetched', function () {
    FakeExchangeRates::$fails = true;

    // A failed stream makes file_get_contents warn, and PHPUnit reports that warning even though
    // the call suppresses it, so its handler steps aside for the length of the call.
    set_error_handler(static fn (): bool => true);

    try {
        expect(fn () => Currency::fromEuro(10)->toUnitedStatesDollar())
            ->toThrow(ExchangeRateException::class, 'Could not fetch the EUR exchange rate for 2020-03-13.');
    } finally {
        restore_error_handler();
    }
});

it('throws when the response carries no rate', function () {
    FakeExchangeRates::$rates = [];

    expect(fn () => Currency::fromEuro(10)->toUnitedStatesDollar())
        ->toThrow(ExchangeRateException::class, 'The EUR exchange rate for 2020-03-13 could not be read.');
});

it('throws when the response carries an unusable rate', function (mixed $rate) {
    FakeExchangeRates::$rates = ['EUR' => $rate];

    expect(fn () => Currency::fromEuro(10)->toUnitedStatesDollar())
        ->toThrow(ExchangeRateException::class, 'The EUR exchange rate for 2020-03-13 could not be read.');
})->with([
    'zero' => [0],
    'negative' => [-0.89526],
    'numeric string' => ['0.89526'],
]);

// JSON has no separate float type, so a whole-number rate can arrive as an integer.
it('accepts a rate served as a whole number', function () {
    FakeExchangeRates::$rates = ['JPY' => 105];

    expect(Currency::fromUnitedStatesDollar(1)->toJapaneseYen()->value)->toBe(105.0);
});

// The ISO code doubles as the symbol, so a formatted amount cannot be read as the wrong dollar.
it('formats an amount with its currency code', function () {
    expect(Currency::fromEuro(1234.5)->format(locale: 'en'))->toBe('1,234.50 EUR');
    expect(Currency::fromAustralianDollar(1234.5)->format(locale: 'en'))->toBe('1,234.50 AUD');

    // The yen has no minor unit, so its precision is zero rather than the usual two.
    expect(Currency::fromJapaneseYen(1234.7)->format(locale: 'en'))->toBe('1,235 JPY');
});
