<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use BadMethodCallException;
use Closure;
use DateMalformedStringException;
use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;
use PHPUnit\Framework\Assert;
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
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TypeError;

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
 * @method static BrazilianReal fromBrazilianReal(float|int $value)
 * @method static BrazilianReal fromBrazilianReais(float|int $value)
 * @method static CanadianDollar fromCanadianDollar(float|int $value)
 * @method static CanadianDollar fromCanadianDollars(float|int $value)
 * @method static SwissFranc fromSwissFranc(float|int $value)
 * @method static SwissFranc fromSwissFrancs(float|int $value)
 * @method static ChineseYuan fromChineseYuan(float|int $value)
 * @method static CzechKoruna fromCzechKoruna(float|int $value)
 * @method static CzechKoruna fromCzechKorunas(float|int $value)
 * @method static DanishKrone fromDanishKrone(float|int $value)
 * @method static DanishKrone fromDanishKroner(float|int $value)
 * @method static Euro fromEuro(float|int $value)
 * @method static Euro fromEuros(float|int $value)
 * @method static BritishPound fromBritishPound(float|int $value)
 * @method static BritishPound fromBritishPounds(float|int $value)
 * @method static HongKongDollar fromHongKongDollar(float|int $value)
 * @method static HongKongDollar fromHongKongDollars(float|int $value)
 * @method static HungarianForint fromHungarianForint(float|int $value)
 * @method static HungarianForint fromHungarianForints(float|int $value)
 * @method static IndonesianRupiah fromIndonesianRupiah(float|int $value)
 * @method static IsraeliNewShekel fromIsraeliNewShekel(float|int $value)
 * @method static IsraeliNewShekel fromIsraeliNewShekels(float|int $value)
 * @method static IndianRupee fromIndianRupee(float|int $value)
 * @method static IndianRupee fromIndianRupees(float|int $value)
 * @method static IcelandicKrona fromIcelandicKrona(float|int $value)
 * @method static IcelandicKrona fromIcelandicKronur(float|int $value)
 * @method static JapaneseYen fromJapaneseYen(float|int $value)
 * @method static SouthKoreanWon fromSouthKoreanWon(float|int $value)
 * @method static MexicanPeso fromMexicanPeso(float|int $value)
 * @method static MexicanPeso fromMexicanPesos(float|int $value)
 * @method static MalaysianRinggit fromMalaysianRinggit(float|int $value)
 * @method static NorwegianKrone fromNorwegianKrone(float|int $value)
 * @method static NorwegianKrone fromNorwegianKroner(float|int $value)
 * @method static NewZealandDollar fromNewZealandDollar(float|int $value)
 * @method static NewZealandDollar fromNewZealandDollars(float|int $value)
 * @method static PhilippinePeso fromPhilippinePeso(float|int $value)
 * @method static PhilippinePeso fromPhilippinePesos(float|int $value)
 * @method static PolishZloty fromPolishZloty(float|int $value)
 * @method static PolishZloty fromPolishZlotys(float|int $value)
 * @method static RomanianLeu fromRomanianLeu(float|int $value)
 * @method static RomanianLeu fromRomanianLei(float|int $value)
 * @method static SwedishKrona fromSwedishKrona(float|int $value)
 * @method static SwedishKrona fromSwedishKronor(float|int $value)
 * @method static SingaporeDollar fromSingaporeDollar(float|int $value)
 * @method static SingaporeDollar fromSingaporeDollars(float|int $value)
 * @method static ThaiBaht fromThaiBaht(float|int $value)
 * @method static TurkishLira fromTurkishLira(float|int $value)
 * @method static TurkishLira fromTurkishLiras(float|int $value)
 * @method static NewTaiwanDollar fromNewTaiwanDollar(float|int $value)
 * @method static NewTaiwanDollar fromNewTaiwanDollars(float|int $value)
 * @method static Silver fromSilver(float|int $value)
 * @method static Gold fromGold(float|int $value)
 * @method static Palladium fromPalladium(float|int $value)
 * @method static Platinum fromPlatinum(float|int $value)
 * @method static SouthAfricanRand fromSouthAfricanRand(float|int $value)
 * @method Currency to(string $unit)
 * @method UnitedStatesDollar toUnitedStatesDollar()
 * @method UnitedStatesDollar toUnitedStatesDollars()
 * @method AustralianDollar toAustralianDollar()
 * @method AustralianDollar toAustralianDollars()
 * @method BrazilianReal toBrazilianReal()
 * @method BrazilianReal toBrazilianReais()
 * @method CanadianDollar toCanadianDollar()
 * @method CanadianDollar toCanadianDollars()
 * @method SwissFranc toSwissFranc()
 * @method SwissFranc toSwissFrancs()
 * @method ChineseYuan toChineseYuan()
 * @method CzechKoruna toCzechKoruna()
 * @method CzechKoruna toCzechKorunas()
 * @method DanishKrone toDanishKrone()
 * @method DanishKrone toDanishKroner()
 * @method Euro toEuro()
 * @method Euro toEuros()
 * @method BritishPound toBritishPound()
 * @method BritishPound toBritishPounds()
 * @method HongKongDollar toHongKongDollar()
 * @method HongKongDollar toHongKongDollars()
 * @method HungarianForint toHungarianForint()
 * @method HungarianForint toHungarianForints()
 * @method IndonesianRupiah toIndonesianRupiah()
 * @method IsraeliNewShekel toIsraeliNewShekel()
 * @method IsraeliNewShekel toIsraeliNewShekels()
 * @method IndianRupee toIndianRupee()
 * @method IndianRupee toIndianRupees()
 * @method IcelandicKrona toIcelandicKrona()
 * @method IcelandicKrona toIcelandicKronur()
 * @method JapaneseYen toJapaneseYen()
 * @method SouthKoreanWon toSouthKoreanWon()
 * @method MexicanPeso toMexicanPeso()
 * @method MexicanPeso toMexicanPesos()
 * @method MalaysianRinggit toMalaysianRinggit()
 * @method NorwegianKrone toNorwegianKrone()
 * @method NorwegianKrone toNorwegianKroner()
 * @method NewZealandDollar toNewZealandDollar()
 * @method NewZealandDollar toNewZealandDollars()
 * @method PhilippinePeso toPhilippinePeso()
 * @method PhilippinePeso toPhilippinePesos()
 * @method PolishZloty toPolishZloty()
 * @method PolishZloty toPolishZlotys()
 * @method RomanianLeu toRomanianLeu()
 * @method RomanianLeu toRomanianLei()
 * @method SwedishKrona toSwedishKrona()
 * @method SwedishKrona toSwedishKronor()
 * @method SingaporeDollar toSingaporeDollar()
 * @method SingaporeDollar toSingaporeDollars()
 * @method ThaiBaht toThaiBaht()
 * @method TurkishLira toTurkishLira()
 * @method TurkishLira toTurkishLiras()
 * @method NewTaiwanDollar toNewTaiwanDollar()
 * @method NewTaiwanDollar toNewTaiwanDollars()
 * @method Silver toSilver()
 * @method Gold toGold()
 * @method Palladium toPalladium()
 * @method Platinum toPlatinum()
 * @method SouthAfricanRand toSouthAfricanRand()
 */
abstract class Currency extends Unit
{
    protected const array IDENTIFIERS = [
        UnitedStatesDollar::class => ['usd', 'united_states_dollar', 'united_states_dollars'],
        AustralianDollar::class => ['aud', 'australian_dollar', 'australian_dollars'],
        BrazilianReal::class => ['brl', 'brazilian_real', 'brazilian_reais'],
        CanadianDollar::class => ['cad', 'canadian_dollar', 'canadian_dollars'],
        SwissFranc::class => ['chf', 'swiss_franc', 'swiss_francs'],
        ChineseYuan::class => ['cny', 'chinese_yuan'],
        CzechKoruna::class => ['czk', 'czech_koruna', 'czech_korunas'],
        DanishKrone::class => ['dkk', 'danish_krone', 'danish_kroner'],
        Euro::class => ['eur', 'euro', 'euros'],
        BritishPound::class => ['gbp', 'british_pound', 'british_pounds'],
        HongKongDollar::class => ['hkd', 'hong_kong_dollar', 'hong_kong_dollars'],
        HungarianForint::class => ['huf', 'hungarian_forint', 'hungarian_forints'],
        IndonesianRupiah::class => ['idr', 'indonesian_rupiah'],
        IsraeliNewShekel::class => ['ils', 'israeli_new_shekel', 'israeli_new_shekels'],
        IndianRupee::class => ['inr', 'indian_rupee', 'indian_rupees'],
        IcelandicKrona::class => ['isk', 'icelandic_krona', 'icelandic_kronur'],
        JapaneseYen::class => ['jpy', 'japanese_yen'],
        SouthKoreanWon::class => ['krw', 'south_korean_won'],
        MexicanPeso::class => ['mxn', 'mexican_peso', 'mexican_pesos'],
        MalaysianRinggit::class => ['myr', 'malaysian_ringgit'],
        NorwegianKrone::class => ['nok', 'norwegian_krone', 'norwegian_kroner'],
        NewZealandDollar::class => ['nzd', 'new_zealand_dollar', 'new_zealand_dollars'],
        PhilippinePeso::class => ['php', 'philippine_peso', 'philippine_pesos'],
        PolishZloty::class => ['pln', 'polish_zloty', 'polish_zlotys'],
        RomanianLeu::class => ['ron', 'romanian_leu', 'romanian_lei'],
        SwedishKrona::class => ['sek', 'swedish_krona', 'swedish_kronor'],
        SingaporeDollar::class => ['sgd', 'singapore_dollar', 'singapore_dollars'],
        ThaiBaht::class => ['thb', 'thai_baht'],
        TurkishLira::class => ['try', 'turkish_lira', 'turkish_liras'],
        NewTaiwanDollar::class => ['twd', 'new_taiwan_dollar', 'new_taiwan_dollars'],
        Silver::class => ['xag', 'silver'],
        Gold::class => ['xau', 'gold'],
        Palladium::class => ['xpd', 'palladium'],
        Platinum::class => ['xpt', 'platinum'],
        SouthAfricanRand::class => ['zar', 'south_african_rand'],
    ];

    private const string ENDPOINT = 'https://api.frankfurter.dev/v2';

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = UnitedStatesDollar::class;

    /**
     * Whether the feed is asked for the dollar price of one unit, rather than for how much of it one
     * dollar buys. The feed rounds a rate to five decimals, so for a unit worth far more than a dollar,
     * such as a troy ounce of gold, only the price keeps its digits.
     */
    protected bool $pricedInDollars = false;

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

    /**
     * The fetches that failed so far, keyed like the rates. While the feed is down, a conversion
     * then fails at once instead of waiting out another timeout. Forgotten along with the rates.
     *
     * @var array<string, array<string, ExchangeRateException>>
     */
    private static array $failures = [];

    /**
     * The rates `fake()` stands in for the feed with, or null while conversions use the feed.
     *
     * @var array<string, float|int|array<string, float|int>>|null
     */
    private static ?array $fake = null;

    /**
     * Each currency and day a conversion asked the fake for, as [code, day or `latest`].
     *
     * @var list<array{string, string}>
     */
    private static array $fetched = [];

    /**
     * What `resolveRatesUsing()` was given, or null to fetch straight from the feed.
     *
     * Configuration rather than state, set once as an app boots, so `flushState()` leaves it alone.
     *
     * @var (Closure(string, string, Closure(): float): mixed)|null
     */
    private static ?Closure $resolver = null;

    // -----------------

    /**
     * Pins conversions to the rates published for a given day.
     *
     * How far back a currency goes is its own — `/v2/currencies` carries a start date per code — and
     * a day before that throws. So does any other day the feed has no rate of its own for, such as
     * one not yet published, rather than borrowing an earlier day's. Passing null goes back to the
     * latest published rates.
     *
     * The day stays pinned for the rest of the process, so code running under Octane or a queue
     * worker should prefer `withDate()`.
     *
     * @param  DateTimeInterface|string|null  $date  The day to convert for, as a date object or anything DateTimeImmutable parses.
     *
     * @throws DateMalformedStringException If the day is a string DateTimeImmutable cannot parse.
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
     * Puts a callback in front of the feed, such as a cache that outlives the process.
     *
     * It is given the currency's ISO code, the day as `Y-m-d` or `latest`, and a closure that fetches
     * the rate from the feed, and returns how much of the currency one dollar buys. It is asked once
     * per currency and day in a process, and never while the rates are faked.
     *
     * @param  (callable(string $code, string $date, Closure(): float $fetch): mixed)|null  $resolver  Null to fetch straight from the feed again.
     */
    public static function resolveRatesUsing(?callable $resolver): void
    {
        self::$resolver = $resolver === null ? null : $resolver(...);

        self::flushRates();
    }

    /**
     * Forgets every rate fetched so far, and every fetch that failed, so the next conversion fetches again.
     */
    public static function flushRates(): void
    {
        self::$rates = [];
        self::$failures = [];
    }

    /**
     * Puts the family back the way a fresh process has it: the latest rates, none fetched yet.
     * The resolver stays, since it is set once as the app boots rather than per request.
     *
     * A long-running process such as Octane or a queue worker should call this as each request or
     * job starts, so a pinned day does not carry over and the latest rates do not go stale.
     */
    public static function flushState(): void
    {
        self::useDate(null);
        self::flushRates();

        self::$fake = null;
        self::$fetched = [];
    }

    // -----------------

    /**
     * Replaces the feed with the given rates, for tests. Until `flushState()`, nothing reaches the
     * network, and a currency or day without a rate here throws as a real one without a rate does.
     *
     * @param  array<string, float|int|array<string, float|int>>  $rates  How much of each currency, by ISO code, one dollar buys: a single rate for every day, or rates by day, in any form `useDate()` reads, and `latest`.
     *
     * @throws InvalidArgumentException If a rate is not a finite number above zero.
     * @throws DateMalformedStringException If a day cannot be parsed.
     */
    public static function fake(array $rates = []): void
    {
        $rates = array_change_key_case($rates, CASE_UPPER);

        foreach ($rates as $code => $rate) {
            foreach (is_array($rate) ? $rate : [$rate] as $value) {
                if (($value > 0 && is_finite($value)) === false) {
                    throw new InvalidArgumentException("The faked $code exchange rate has to be a finite number above zero.");
                }
            }

            if (is_array($rate)) {
                $rates[$code] = array_combine(array_map(self::day(...), array_keys($rate)), $rate);
            }
        }

        self::flushRates();

        self::$fake = $rates;
        self::$fetched = [];
    }

    /**
     * Asserts that a conversion asked the fake for the currency, on the given day or on any.
     *
     * @param  string|null  $date  A day in any form `useDate()` reads, `latest`, or null for any day.
     *
     * @throws DateMalformedStringException If the day cannot be parsed.
     */
    public static function assertFetched(string $code, ?string $date = null): void
    {
        $date = $date === null ? null : self::day($date);

        Assert::assertNotEmpty(self::recorded($code, $date), self::describe($code, $date).' was not fetched. '.self::fetchedSoFar());
    }

    /**
     * Asserts that no conversion asked the fake for the currency, on the given day or on any.
     *
     * @param  string|null  $date  A day in any form `useDate()` reads, `latest`, or null for any day.
     *
     * @throws DateMalformedStringException If the day cannot be parsed.
     */
    public static function assertNotFetched(string $code, ?string $date = null): void
    {
        $date = $date === null ? null : self::day($date);

        Assert::assertEmpty(self::recorded($code, $date), self::describe($code, $date).' was fetched.');
    }

    public static function assertNothingFetched(): void
    {
        Assert::assertEmpty(self::recorded(), 'Nothing should have been fetched. '.self::fetchedSoFar());
    }

    /**
     * What the fake was asked for, narrowed to a currency and a day when given.
     *
     * @return list<array{string, string}>
     */
    private static function recorded(?string $code = null, ?string $date = null): array
    {
        Assert::assertNotNull(self::$fake, 'Currency::fake() has to be called before its rates can be asserted.');

        return array_values(array_filter(self::$fetched, static fn (array $fetched): bool => ($code === null || $fetched[0] === strtoupper($code)) && ($date === null || $fetched[1] === $date)));
    }

    /**
     * A day as rates are keyed by it: `Y-m-d`, or `latest`.
     *
     * @throws DateMalformedStringException If the day cannot be parsed.
     */
    private static function day(string $day): string
    {
        return $day === 'latest' ? $day : new DateTimeImmutable($day)->format('Y-m-d');
    }

    private static function describe(string $code, ?string $date): string
    {
        return match ($date) {
            null => strtoupper($code),
            'latest' => strtoupper($code).' at the latest rates',
            default => strtoupper($code)." on $date",
        };
    }

    private static function fetchedSoFar(): string
    {
        $fetched = array_map(static fn (array $fetched): string => self::describe(...$fetched), self::$fetched);

        return 'Fetched: '.($fetched === [] ? 'nothing' : implode(', ', $fetched)).'.';
    }

    // -----------------

    /**
     * Here only for its `@throws`: PHPStan takes the magic methods' exceptions from this docblock,
     * and without the rate exception it calls an app's `catch` for one dead code.
     *
     * @param  array<int, mixed>  $parameters
     *
     * @throws ExchangeRateException|InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     * @throws TypeError If the value passed to a magic from method is not a number.
     */
    public static function __callStatic(string $name, array $parameters = []): Unit
    {
        return parent::__callStatic($name, $parameters);
    }

    /**
     * Here only for its `@throws`, as `__callStatic()` is.
     *
     * @param  array<int, mixed>  $parameters
     *
     * @throws ExchangeRateException|InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     */
    public function __call(string $name, array $parameters = []): Unit
    {
        return parent::__call($name, $parameters);
    }

    // -----------------

    /**
     * intl names a currency by its ISO code, which is also its symbol: "100.00 euros".
     */
    protected function skeleton(): string
    {
        return "currency/$this->symbol";
    }

    /**
     * Amounts in one currency compare as dollars do, since its rate would scale both alike. The
     * dollar is the base unit, so it needs no rate itself and goes straight to the usual comparison.
     *
     * @throws ExchangeRateException|IncompatibleUnitException
     */
    public function compareTo(Unit|float|int $other): int
    {
        if ($this instanceof UnitedStatesDollar === false && ($other instanceof Unit === false || $other::class === static::class)) {
            return new UnitedStatesDollar($this->value)->compareTo($other instanceof Unit ? $other->value : $other);
        }

        return parent::compareTo($other);
    }

    /**
     * Amounts in one currency divide as they are, since its rate would scale both alike.
     *
     * @return ($divisor is Unit ? float : static)
     *
     * @throws ExchangeRateException|IncompatibleUnitException
     */
    public function divide(Unit|float|int $divisor): static|float
    {
        return $divisor instanceof Unit && $divisor::class === static::class ? $this->value / $divisor->value : parent::divide($divisor);
    }

    protected function toBaseValue(float|int $value): float|int
    {
        return $value / self::rate($this->symbol, $this->pricedInDollars);
    }

    protected function fromBaseValue(float|int $value): float|int
    {
        return $value * self::rate($this->symbol, $this->pricedInDollars);
    }

    /**
     * The number of units of the given currency one dollar buys on the configured day.
     *
     * @param  string  $code  The ISO 4217 code of the currency, which is also its symbol.
     * @param  bool  $pricedInDollars  Whether to ask the feed for the dollar price of one unit instead.
     *
     * @throws ExchangeRateException If the rate is not published or cannot be fetched.
     */
    private static function rate(string $code, bool $pricedInDollars): float
    {
        $date = self::$date ?? 'latest';

        if (isset(self::$failures[$date][$code])) {
            throw new ExchangeRateException(self::$failures[$date][$code]->getMessage(), previous: self::$failures[$date][$code]);
        }

        try {
            return self::$rates[$date][$code] ??= match (true) {
                self::$fake !== null => self::fakedRate($date, $code),
                self::$resolver !== null => self::resolvedRate(self::$resolver, $date, $code, $pricedInDollars),
                default => self::fetchRate($date, $code, $pricedInDollars),
            };
        } catch (ExchangeRateException $exception) {
            throw self::$failures[$date][$code] = $exception;
        }
    }

    /**
     * The rate `fake()` was given for the currency and day, recording that it was asked for.
     *
     * @throws ExchangeRateException If the fake has no rate for them.
     */
    private static function fakedRate(string $date, string $code): float
    {
        self::$fetched[] = [$code, $date];

        $rate = self::$fake[$code] ?? null;
        $rate = is_array($rate) ? ($rate[$date] ?? null) : $rate;

        return $rate ?? throw new ExchangeRateException($date === 'latest' ? "No latest $code exchange rate was faked." : "No $code exchange rate was faked for $date.");
    }

    /**
     * The rate the resolver gives for the currency and day. It may come out of a cache, which can
     * hand a number back as a string, so anything numeric goes.
     *
     * @param  Closure(string, string, Closure(): float): mixed  $resolver
     *
     * @throws ExchangeRateException If the rate is not a finite number above zero, or the resolver's fetch fails.
     */
    private static function resolvedRate(Closure $resolver, string $date, string $code, bool $pricedInDollars): float
    {
        $rate = $resolver($code, $date, static fn (): float => self::fetchRate($date, $code, $pricedInDollars));
        $rate = is_numeric($rate) ? (float) $rate : 0.0;

        if (($rate > 0 && is_finite($rate)) === false) {
            throw new ExchangeRateException('The rate resolver gave no usable rate for '.self::describe($code, $date).'.');
        }

        return $rate;
    }

    /**
     * Fetches the single pair being converted, quoted against the family's own base unit.
     *
     * An unknown currency and a day before its history starts answer with an error status, so a
     * failed request covers them. A day with no rate of its own answers with the most recent earlier
     * one instead, which is refused rather than passed off as that day's.
     *
     * @param  string  $date  The day to fetch for, or `latest` for the most recent publication.
     * @param  bool  $pricedInDollars  Whether to ask for the dollar price of one unit, and invert it.
     *
     * @throws ExchangeRateException If the rate cannot be fetched or read, or is for another day.
     */
    private static function fetchRate(string $date, string $code, bool $pricedInDollars): float
    {
        $pair = $pricedInDollars ? "$code/USD" : "USD/$code";
        $url = self::ENDPOINT."/rate/$pair".($date === 'latest' ? '' : "?date=$date");
        $subject = $date === 'latest' ? "the latest $code exchange rate" : "the $code exchange rate for $date";
        $reason = '';

        // The first warning names the cause, such as a 404 or `allow_url_fopen` being off.
        set_error_handler(static function (int $level, string $message) use (&$reason): bool {
            $reason = $reason === '' ? trim($message) : $reason;

            return true;
        });

        try {
            $response = file_get_contents($url, false, stream_context_create([
                'http' => ['timeout' => 10, 'header' => 'Accept: application/json'],
            ]));
        } finally {
            restore_error_handler();
        }

        if ($response === false) {
            throw new ExchangeRateException("Could not fetch $subject: $reason");
        }

        $payload = json_decode($response, true);
        $rate = is_array($payload) ? ($payload['rate'] ?? null) : null;
        $day = is_array($payload) ? ($payload['date'] ?? null) : null;

        if ((is_float($rate) === false && is_int($rate) === false) || $rate <= 0) {
            throw new ExchangeRateException(ucfirst($subject).' could not be read.');
        }

        if ($date !== 'latest' && $day !== $date) {
            throw new ExchangeRateException("No $code exchange rate was published for $date.");
        }

        return $pricedInDollars ? 1 / $rate : $rate;
    }
}
