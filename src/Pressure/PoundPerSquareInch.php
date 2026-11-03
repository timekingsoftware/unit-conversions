<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

/**
 * One psi is 4.4482216152605 N over 0.00064516 m², or exactly 6894.757293168361 Pa.
 */
final class PoundPerSquareInch extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'pound-force-per-square-inch';

    protected float|int $factor = 6894.757293168361;

    protected string $symbol = 'psi';
}
