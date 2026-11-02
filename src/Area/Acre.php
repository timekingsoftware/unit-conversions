<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

/**
 * The international acre of 4840 square yards, or exactly 4046.8564224 m².
 */
final class Acre extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'acre';

    protected float|int $factor = 4046.8564224;

    protected string $symbol = 'ac';
}
