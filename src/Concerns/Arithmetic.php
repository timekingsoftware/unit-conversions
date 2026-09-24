<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Concerns;

use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Unit;

/**
 * Arithmetic on a unit's value: adding, subtracting and rounding.
 *
 * @phpstan-require-extends Unit
 */
trait Arithmetic
{
    /**
     * Returns a new instance with the given amount added.
     *
     * A unit of the same family is converted to this unit first, so the result is
     * always expressed in this unit. A bare number is taken to be in this unit.
     *
     * @param  Unit|float|int  $amount  The amount to add.
     * @return static A new instance holding the sum.
     *
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public function add(Unit|float|int $amount): static
    {
        return new static($this->value + $this->amountInThisUnit($amount));
    }

    /**
     * Returns a new instance with the given amount subtracted.
     *
     * A unit of the same family is converted to this unit first, so the result is
     * always expressed in this unit. A bare number is taken to be in this unit.
     *
     * @param  Unit|float|int  $amount  The amount to subtract.
     * @return static A new instance holding the difference.
     *
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public function subtract(Unit|float|int $amount): static
    {
        return new static($this->value - $this->amountInThisUnit($amount));
    }

    /**
     * Returns a new instance with the value rounded.
     *
     * @param  int|null  $precision  The number of decimal places to round to, or null for the unit's own precision.
     * @return static A new instance holding the rounded value.
     */
    public function round(?int $precision = null): static
    {
        // Adding zero turns a -0.0, which a value rounded up to zero keeps, into 0.0.
        return new static(round($this->value, $precision ?? $this->precision) + 0.0);
    }

    /**
     * Expresses the given amount as a plain number in this unit.
     *
     * @param  Unit|float|int  $amount  The amount to express in this unit.
     * @return float The amount in this unit.
     *
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    protected function amountInThisUnit(Unit|float|int $amount): float
    {
        return $amount instanceof Unit ? $amount->to(static::class)->value : (float) $amount;
    }
}
