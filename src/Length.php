<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Length\Centimeter;
use TimeKing\UnitConversions\Length\Decimeter;
use TimeKing\UnitConversions\Length\Foot;
use TimeKing\UnitConversions\Length\Hectometer;
use TimeKing\UnitConversions\Length\Inch;
use TimeKing\UnitConversions\Length\Kilometer;
use TimeKing\UnitConversions\Length\Meter;
use TimeKing\UnitConversions\Length\Micrometer;
use TimeKing\UnitConversions\Length\Mile;
use TimeKing\UnitConversions\Length\Millimeter;
use TimeKing\UnitConversions\Length\Nanometer;
use TimeKing\UnitConversions\Length\NauticalMile;
use TimeKing\UnitConversions\Length\Yard;

/**
 * @method static Length from(float|int $value, string $unit)
 * @method static Length parse(string $value, ?string $locale = null)
 * @method static Kilometer fromKilometers(float|int $value)
 * @method static Hectometer fromHectometers(float|int $value)
 * @method static Meter fromMeters(float|int $value)
 * @method static Decimeter fromDecimeters(float|int $value)
 * @method static Centimeter fromCentimeters(float|int $value)
 * @method static Millimeter fromMillimeters(float|int $value)
 * @method static Micrometer fromMicrometers(float|int $value)
 * @method static Nanometer fromNanometers(float|int $value)
 * @method static Mile fromMiles(float|int $value)
 * @method static Yard fromYards(float|int $value)
 * @method static Foot fromFeet(float|int $value)
 * @method static Inch fromInches(float|int $value)
 * @method static NauticalMile fromNauticalMiles(float|int $value)
 * @method Length to(string $unit)
 * @method Kilometer toKilometers()
 * @method Hectometer toHectometers()
 * @method Meter toMeters()
 * @method Decimeter toDecimeters()
 * @method Centimeter toCentimeters()
 * @method Millimeter toMillimeters()
 * @method Micrometer toMicrometers()
 * @method Nanometer toNanometers()
 * @method Mile toMiles()
 * @method Yard toYards()
 * @method Foot toFeet()
 * @method Inch toInches()
 * @method NauticalMile toNauticalMiles()
 */
abstract class Length extends Unit
{
    protected const array IDENTIFIERS = [
        Kilometer::class => ['km', 'kilometers'],
        Hectometer::class => ['hm', 'hectometers'],
        Meter::class => ['m', 'meters'],
        Decimeter::class => ['dm', 'decimeters'],
        Centimeter::class => ['cm', 'centimeters'],
        Millimeter::class => ['mm', 'millimeters'],
        Micrometer::class => ["\u{00B5}m", "\u{03BC}m", 'micrometers'],
        Nanometer::class => ['nm', 'nanometers'],
        Mile::class => ['mi', 'miles'],
        Yard::class => ['yd', 'yards'],
        Foot::class => ['ft', 'feet'],
        Inch::class => ['in', 'inches'],
        NauticalMile::class => ['nmi', 'nautical_miles'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Meter::class;
}
