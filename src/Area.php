<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Area\Acre;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareCentimeter;
use TimeKing\UnitConversions\Area\SquareDecimeter;
use TimeKing\UnitConversions\Area\SquareFoot;
use TimeKing\UnitConversions\Area\SquareInch;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Area\SquareMeter;
use TimeKing\UnitConversions\Area\SquareMile;
use TimeKing\UnitConversions\Area\SquareMillimeter;
use TimeKing\UnitConversions\Area\SquareYard;

/**
 * @method static Area from(float|int $value, string $unit)
 * @method static Area parse(string $value, ?string $locale = null)
 * @method static SquareKilometer fromSquareKilometers(float|int $value)
 * @method static Hectare fromHectares(float|int $value)
 * @method static SquareMeter fromSquareMeters(float|int $value)
 * @method static SquareDecimeter fromSquareDecimeters(float|int $value)
 * @method static SquareCentimeter fromSquareCentimeters(float|int $value)
 * @method static SquareMillimeter fromSquareMillimeters(float|int $value)
 * @method static SquareMile fromSquareMiles(float|int $value)
 * @method static Acre fromAcres(float|int $value)
 * @method static SquareYard fromSquareYards(float|int $value)
 * @method static SquareFoot fromSquareFeet(float|int $value)
 * @method static SquareInch fromSquareInches(float|int $value)
 * @method Area to(string $unit)
 * @method SquareKilometer toSquareKilometers()
 * @method Hectare toHectares()
 * @method SquareMeter toSquareMeters()
 * @method SquareDecimeter toSquareDecimeters()
 * @method SquareCentimeter toSquareCentimeters()
 * @method SquareMillimeter toSquareMillimeters()
 * @method SquareMile toSquareMiles()
 * @method Acre toAcres()
 * @method SquareYard toSquareYards()
 * @method SquareFoot toSquareFeet()
 * @method SquareInch toSquareInches()
 */
abstract class Area extends Unit
{
    protected const array IDENTIFIERS = [
        SquareKilometer::class => ['km2', 'square_kilometers'],
        Hectare::class => ['ha', 'hectares'],
        SquareMeter::class => ['m2', 'square_meters'],
        SquareDecimeter::class => ['dm2', 'square_decimeters'],
        SquareCentimeter::class => ['cm2', 'square_centimeters'],
        SquareMillimeter::class => ['mm2', 'square_millimeters'],
        SquareMile::class => ['mi2', 'square_miles'],
        Acre::class => ['ac', 'acres'],
        SquareYard::class => ['yd2', 'square_yards'],
        SquareFoot::class => ['ft2', 'square_feet'],
        SquareInch::class => ['in2', 'square_inches'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = SquareMeter::class;
}
