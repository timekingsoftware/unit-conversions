<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Concerns;

trait BaseUnit
{
    protected function toBaseValue(float|int $value): float|int
    {
        return $value;
    }

    protected function fromBaseValue(float|int $value): float|int
    {
        return $value;
    }
}
