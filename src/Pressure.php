<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Pressure\Atmosphere;
use TimeKing\UnitConversions\Pressure\Bar;
use TimeKing\UnitConversions\Pressure\Hectopascal;
use TimeKing\UnitConversions\Pressure\InchOfMercury;
use TimeKing\UnitConversions\Pressure\Kilopascal;
use TimeKing\UnitConversions\Pressure\Megapascal;
use TimeKing\UnitConversions\Pressure\Millibar;
use TimeKing\UnitConversions\Pressure\MillimeterOfMercury;
use TimeKing\UnitConversions\Pressure\Pascal;
use TimeKing\UnitConversions\Pressure\PoundPerSquareInch;

/**
 * @method static Pressure from(float|int $value, string $unit)
 * @method static Pressure parse(string $value, ?string $locale = null)
 * @method static Megapascal fromMegapascals(float|int $value)
 * @method static Kilopascal fromKilopascals(float|int $value)
 * @method static Hectopascal fromHectopascals(float|int $value)
 * @method static Pascal fromPascals(float|int $value)
 * @method static Bar fromBars(float|int $value)
 * @method static Millibar fromMillibars(float|int $value)
 * @method static Atmosphere fromAtmospheres(float|int $value)
 * @method static MillimeterOfMercury fromMillimetersOfMercury(float|int $value)
 * @method static InchOfMercury fromInchesOfMercury(float|int $value)
 * @method static PoundPerSquareInch fromPoundsPerSquareInch(float|int $value)
 * @method Pressure to(string $unit)
 * @method Megapascal toMegapascals()
 * @method Kilopascal toKilopascals()
 * @method Hectopascal toHectopascals()
 * @method Pascal toPascals()
 * @method Bar toBars()
 * @method Millibar toMillibars()
 * @method Atmosphere toAtmospheres()
 * @method MillimeterOfMercury toMillimetersOfMercury()
 * @method InchOfMercury toInchesOfMercury()
 * @method PoundPerSquareInch toPoundsPerSquareInch()
 */
abstract class Pressure extends Unit
{
    protected const array IDENTIFIERS = [
        // 'mpa' is megapascal: identifiers are matched lowercased, so millipascal
        // cannot be told apart from it and is left out of the family.
        Megapascal::class => ['mpa', 'megapascals'],
        Kilopascal::class => ['kpa', 'kilopascals'],
        Hectopascal::class => ['hpa', 'hectopascals'],
        Pascal::class => ['pa', 'pascals'],
        Bar::class => ['bar', 'bars'],
        Millibar::class => ['mbar', 'millibars'],
        Atmosphere::class => ['atm', 'atmospheres'],
        MillimeterOfMercury::class => ['mmhg', 'torr', 'millimeters_of_mercury'],
        InchOfMercury::class => ['inhg', 'inches_of_mercury'],
        PoundPerSquareInch::class => ['psi', 'pounds_per_square_inch'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Pascal::class;
}
