<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Speed\FootPerSecond;
use TimeKing\UnitConversions\Speed\KilometerPerHour;
use TimeKing\UnitConversions\Speed\Knot;
use TimeKing\UnitConversions\Speed\MeterPerSecond;
use TimeKing\UnitConversions\Speed\MilePerHour;

/**
 * @method static Speed from(float|int $value, string $unit)
 * @method static Speed parse(string $value, ?string $locale = null)
 * @method static MeterPerSecond fromMetersPerSecond(float|int $value)
 * @method static KilometerPerHour fromKilometersPerHour(float|int $value)
 * @method static FootPerSecond fromFeetPerSecond(float|int $value)
 * @method static MilePerHour fromMilesPerHour(float|int $value)
 * @method static Knot fromKnots(float|int $value)
 * @method Speed to(string $unit)
 * @method MeterPerSecond toMetersPerSecond()
 * @method KilometerPerHour toKilometersPerHour()
 * @method FootPerSecond toFeetPerSecond()
 * @method MilePerHour toMilesPerHour()
 * @method Knot toKnots()
 */
abstract class Speed extends Unit
{
    protected const array IDENTIFIERS = [
        MeterPerSecond::class => ['m/s', 'meters_per_second'],
        KilometerPerHour::class => ['km/h', 'kilometers_per_hour'],
        FootPerSecond::class => ['ft/s', 'feet_per_second'],
        MilePerHour::class => ['mph', 'miles_per_hour'],
        Knot::class => ['kn', 'knots'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = MeterPerSecond::class;
}
