<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Power\Gigawatt;
use TimeKing\UnitConversions\Power\Horsepower;
use TimeKing\UnitConversions\Power\HorsepowerMetric;
use TimeKing\UnitConversions\Power\Kilowatt;
use TimeKing\UnitConversions\Power\Megawatt;
use TimeKing\UnitConversions\Power\Watt;

/**
 * @method static Power from(float|int $value, string $unit)
 * @method static Power parse(string $value, ?string $locale = null)
 * @method static Gigawatt fromGigawatts(float|int $value)
 * @method static Megawatt fromMegawatts(float|int $value)
 * @method static Kilowatt fromKilowatts(float|int $value)
 * @method static Watt fromWatts(float|int $value)
 * @method static Horsepower fromHorsepower(float|int $value)
 * @method static HorsepowerMetric fromHorsepowerMetric(float|int $value)
 * @method Power to(string $unit)
 * @method Gigawatt toGigawatts()
 * @method Megawatt toMegawatts()
 * @method Kilowatt toKilowatts()
 * @method Watt toWatts()
 * @method Horsepower toHorsepower()
 * @method HorsepowerMetric toHorsepowerMetric()
 */
abstract class Power extends Unit
{
    protected const array IDENTIFIERS = [
        Gigawatt::class => ['gw', 'gigawatts'],
        // 'mw' is megawatt: identifiers are matched lowercased, so milliwatt
        // cannot be told apart from it and is left out of the family.
        Megawatt::class => ['mw', 'megawatts'],
        Kilowatt::class => ['kw', 'kilowatts'],
        Watt::class => ['w', 'watts'],
        Horsepower::class => ['hp', 'horsepower'],
        HorsepowerMetric::class => ['ps', 'horsepower_metric'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Watt::class;
}
