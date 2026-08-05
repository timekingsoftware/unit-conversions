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
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Watt::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'gw', 'gigawatts' => Gigawatt::class,
            // 'mw' is megawatt: identifiers are matched lowercased, so milliwatt
            // cannot be told apart from it and is left out of the family.
            'mw', 'megawatts' => Megawatt::class,
            'kw', 'kilowatts' => Kilowatt::class,
            'w', 'watts' => Watt::class,
            'hp', 'horsepower' => Horsepower::class,
            'ps', 'horsepower_metric' => HorsepowerMetric::class,
            default => null,
        };
    }
}
