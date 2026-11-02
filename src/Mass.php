<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Mass\Carat;
use TimeKing\UnitConversions\Mass\Grain;
use TimeKing\UnitConversions\Mass\Gram;
use TimeKing\UnitConversions\Mass\Kilogram;
use TimeKing\UnitConversions\Mass\LongTon;
use TimeKing\UnitConversions\Mass\Microgram;
use TimeKing\UnitConversions\Mass\Milligram;
use TimeKing\UnitConversions\Mass\Ounce;
use TimeKing\UnitConversions\Mass\Pound;
use TimeKing\UnitConversions\Mass\ShortTon;
use TimeKing\UnitConversions\Mass\Stone;
use TimeKing\UnitConversions\Mass\Tonne;

/**
 * @method static Mass from(float|int $value, string $unit)
 * @method static Mass parse(string $value, ?string $locale = null)
 * @method static Tonne fromTonnes(float|int $value)
 * @method static Kilogram fromKilograms(float|int $value)
 * @method static Gram fromGrams(float|int $value)
 * @method static Milligram fromMilligrams(float|int $value)
 * @method static Microgram fromMicrograms(float|int $value)
 * @method static Carat fromCarats(float|int $value)
 * @method static LongTon fromLongTons(float|int $value)
 * @method static ShortTon fromShortTons(float|int $value)
 * @method static Stone fromStones(float|int $value)
 * @method static Pound fromPounds(float|int $value)
 * @method static Ounce fromOunces(float|int $value)
 * @method static Grain fromGrains(float|int $value)
 * @method Mass to(string $unit)
 * @method Tonne toTonnes()
 * @method Kilogram toKilograms()
 * @method Gram toGrams()
 * @method Milligram toMilligrams()
 * @method Microgram toMicrograms()
 * @method Carat toCarats()
 * @method LongTon toLongTons()
 * @method ShortTon toShortTons()
 * @method Stone toStones()
 * @method Pound toPounds()
 * @method Ounce toOunces()
 * @method Grain toGrains()
 */
abstract class Mass extends Unit
{
    protected const array IDENTIFIERS = [
        Tonne::class => ['t', 'tonnes'],
        Kilogram::class => ['kg', 'kilograms'],
        Gram::class => ['g', 'grams'],
        Milligram::class => ['mg', 'milligrams'],
        Microgram::class => ["\u{00B5}g", "\u{03BC}g", 'mcg', 'micrograms'],
        Carat::class => ['ct', 'carats'],
        LongTon::class => ['long tn', 'long_tons'],
        ShortTon::class => ['short tn', 'short_tons'],
        Stone::class => ['st', 'stones'],
        Pound::class => ['lb', 'pounds'],
        Ounce::class => ['oz', 'ounces'],
        Grain::class => ['gr', 'grains'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Gram::class;
}
