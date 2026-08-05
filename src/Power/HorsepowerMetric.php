<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Power;

/**
 * Metric horsepower (PS, ch, pk): 75 kilogram-force meters per second, or exactly 735.49875 W.
 */
final class HorsepowerMetric extends Power
{
    use SymmetricalUnit;

    protected float|int $factor = 735.49875;

    protected string $symbol = 'PS';
}
