<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Energy\BritishThermalUnit;
use TimeKing\UnitConversions\Energy\Calorie;
use TimeKing\UnitConversions\Energy\Joule;
use TimeKing\UnitConversions\Energy\Kilocalorie;
use TimeKing\UnitConversions\Energy\Kilojoule;
use TimeKing\UnitConversions\Energy\KilowattHour;
use TimeKing\UnitConversions\Energy\Megajoule;
use TimeKing\UnitConversions\Energy\MegawattHour;
use TimeKing\UnitConversions\Energy\WattHour;

/**
 * @method static Energy from(float|int $value, string $unit)
 * @method static Megajoule fromMegajoules(float|int $value)
 * @method static Kilojoule fromKilojoules(float|int $value)
 * @method static Joule fromJoules(float|int $value)
 * @method static MegawattHour fromMegawattHours(float|int $value)
 * @method static KilowattHour fromKilowattHours(float|int $value)
 * @method static WattHour fromWattHours(float|int $value)
 * @method static Kilocalorie fromKilocalories(float|int $value)
 * @method static Calorie fromCalories(float|int $value)
 * @method static BritishThermalUnit fromBritishThermalUnits(float|int $value)
 * @method Energy to(string $unit)
 * @method Megajoule toMegajoules()
 * @method Kilojoule toKilojoules()
 * @method Joule toJoules()
 * @method MegawattHour toMegawattHours()
 * @method KilowattHour toKilowattHours()
 * @method WattHour toWattHours()
 * @method Kilocalorie toKilocalories()
 * @method Calorie toCalories()
 * @method BritishThermalUnit toBritishThermalUnits()
 */
abstract class Energy extends Unit
{
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Joule::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            // 'mj' is megajoule: identifiers are matched lowercased, so millijoule
            // cannot be told apart from it and is left out of the family.
            'mj', 'megajoules' => Megajoule::class,
            'kj', 'kilojoules' => Kilojoule::class,
            'j', 'joules' => Joule::class,
            'mwh', 'megawatt_hours' => MegawattHour::class,
            'kwh', 'kilowatt_hours' => KilowattHour::class,
            'wh', 'watt_hours' => WattHour::class,
            'kcal', 'kilocalories' => Kilocalorie::class,
            'cal', 'calories' => Calorie::class,
            'btu', 'british_thermal_units' => BritishThermalUnit::class,
            default => null,
        };
    }
}
