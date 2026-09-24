<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Concerns;

use DivisionByZeroError;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Unit;

/**
 * Arithmetic on a unit's value: adding, subtracting, scaling, dividing, rounding, and the sum and
 * average of several values.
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
     * Returns a new instance with the value multiplied by a number, in this unit.
     *
     * @param  float|int  $factor  The number to multiply by.
     * @return static A new instance holding the product.
     */
    public function multiply(float|int $factor): static
    {
        return new static($this->value * $factor);
    }

    /**
     * Divides by a number, giving a new instance in this unit, or by another value of the same
     * family, giving the plain ratio between the two.
     *
     * A ratio is taken in the family's base unit, as a comparison is, so it does not depend on which
     * units the two values are in: temperatures divide in kelvin, and fuel economy by economy.
     *
     * @param  Unit|float|int  $divisor  The number, or the value of the same family, to divide by.
     * @return ($divisor is Unit ? float : static) The quotient in this unit, or the ratio.
     *
     * @throws DivisionByZeroError If the divisor is zero.
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function divide(Unit|float|int $divisor): static|float
    {
        return $divisor instanceof Unit
            ? $this->toBaseValue($this->value) / $divisor->convertTo($this->baseUnit)->value
            : new static($this->value / $divisor);
    }

    /**
     * Returns a new instance with the value rounded.
     *
     * @param  int|null  $precision  The number of decimal places to round to, or null for the unit's own precision.
     * @return static A new instance holding the rounded value.
     */
    public function round(?int $precision = null): static
    {
        return new static($this->roundedValue($precision));
    }

    /**
     * The value rounded as `round()` rounds it, for `format()`, which needs only the number.
     */
    protected function roundedValue(?int $precision): float
    {
        // Adding zero turns a -0.0, which a value rounded up to zero keeps, into 0.0.
        return round($this->value, $precision ?? $this->precision) + 0.0;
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
        return $amount instanceof Unit ? $amount->convertTo(static::class)->value : (float) $amount;
    }

    /**
     * Adds the given values up in the first one's unit.
     *
     * Each value is converted as a reading, as `to()` converts it, rather than added as `add()`
     * adds: that makes no difference except to temperatures, where `add()` takes a difference.
     *
     * @template T of Unit
     *
     * @param  T  $first
     * @return T The sum, in the first value's unit.
     *
     * @throws IncompatibleUnitException If a value belongs to another family than this one.
     */
    public static function sum(Unit $first, Unit ...$others): Unit
    {
        static::ensureInFamily($first, 'add up');

        return new $first(array_sum(array_map(static fn (Unit $unit): float => $unit->convertTo($first::class)->value, [$first, ...$others])));
    }

    /**
     * Averages the given values in the first one's unit, taking each as a reading as `sum()` does.
     *
     * @template T of Unit
     *
     * @param  T  $first
     * @return T The average, in the first value's unit.
     *
     * @throws IncompatibleUnitException If a value belongs to another family than this one.
     */
    public static function average(Unit $first, Unit ...$others): Unit
    {
        $sum = static::sum($first, ...$others);

        return new $sum($sum->value / (1 + count($others)));
    }
}
