<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Concerns;

/**
 * Converts through a single linear factor: the number of base units in one of this unit.
 *
 * Using classes must declare a `$factor` property.
 */
trait SymmetricalUnit
{
    protected function toBaseValue(float|int $value): float|int
    {
        return $value * $this->factor;
    }

    protected function fromBaseValue(float|int $value): float|int
    {
        return $value / $this->factor;
    }
}
