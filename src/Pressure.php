<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Pressure\Atmosphere;
use TimeKing\UnitConversions\Pressure\Bar;
use TimeKing\UnitConversions\Pressure\Pascal;
use TimeKing\UnitConversions\Pressure\PoundPerSquareInch;

/**
 * @method static Pressure from(float|int $value, string $unit)
 * @method static Pascal fromPascals(float|int $value)
 * @method static Bar fromBars(float|int $value)
 * @method static Atmosphere fromAtmospheres(float|int $value)
 * @method static PoundPerSquareInch fromPoundsPerSquareInch(float|int $value)
 * @method Pressure to(string $unit)
 * @method Pascal toPascals()
 * @method Bar toBars()
 * @method Atmosphere toAtmospheres()
 * @method PoundPerSquareInch toPoundsPerSquareInch()
 */
abstract class Pressure extends Unit
{
    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Pascal::class;

    // -----------------

    public static function classFromIdentifier(string $identifier): ?string
    {
        return match ($identifier) {
            'pa', 'pascals' => Pascal::class,
            'bar', 'bars' => Bar::class,
            'atm', 'atmospheres' => Atmosphere::class,
            'psi', 'pounds_per_square_inch' => PoundPerSquareInch::class,
            default => null,
        };
    }
}
