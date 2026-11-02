<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

/**
 * The square statute mile of 640 acres, or exactly 2589988.110336 m².
 */
final class SquareMile extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-mile';

    protected float|int $factor = 2589988.110336;

    protected string $symbol = 'mi2';
}
