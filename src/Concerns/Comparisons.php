<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Concerns;

use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Unit;

/**
 * Comparing a unit with another of its family, and picking the largest or smallest of several.
 *
 * @phpstan-require-extends Unit
 */
trait Comparisons
{
    /**
     * Compares the value with another unit of the same family, or with a bare number in this unit.
     *
     * Both sides are compared in the family's base unit, so the answer does not depend on which
     * side asks, even where two units run in opposite directions, as km/l and l/100km do. Values
     * within a relative 1e-9 of each other are equal, which absorbs the rounding a conversion adds.
     *
     * @param  Unit|float|int  $other  The value to compare with.
     * @return int -1, 0 or 1 as this value is less than, equal to or greater than the other.
     *
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function compareTo(Unit|float|int $other): int
    {
        $value = $this->toBaseUnit()->value;
        $otherValue = ($other instanceof Unit ? $other : new static($other))->to($this->baseUnit)->value;

        return $value === $otherValue || abs($value - $otherValue) <= 1E-9 * max(abs($value), abs($otherValue)) ? 0 : $value <=> $otherValue;
    }

    /**
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function isEqualTo(Unit|float|int $other): bool
    {
        return $this->compareTo($other) === 0;
    }

    /**
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function isGreaterThan(Unit|float|int $other): bool
    {
        return $this->compareTo($other) > 0;
    }

    /**
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function isGreaterThanOrEqualTo(Unit|float|int $other): bool
    {
        return $this->compareTo($other) >= 0;
    }

    /**
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function isLessThan(Unit|float|int $other): bool
    {
        return $this->compareTo($other) < 0;
    }

    /**
     * @throws IncompatibleUnitException If the given unit belongs to another family.
     */
    public function isLessThanOrEqualTo(Unit|float|int $other): bool
    {
        return $this->compareTo($other) <= 0;
    }

    /**
     * Returns the largest of the given values as it was passed in; the first of equal values wins.
     *
     * @template T of Unit
     *
     * @param  T  $first
     * @param  T  ...$others
     * @return T
     *
     * @throws IncompatibleUnitException If a value belongs to another family than this one.
     */
    public static function max(Unit $first, Unit ...$others): Unit
    {
        return static::extreme(1, $first, ...$others);
    }

    /**
     * Returns the smallest of the given values as it was passed in; the first of equal values wins.
     *
     * @template T of Unit
     *
     * @param  T  $first
     * @param  T  ...$others
     * @return T
     *
     * @throws IncompatibleUnitException If a value belongs to another family than this one.
     */
    public static function min(Unit $first, Unit ...$others): Unit
    {
        return static::extreme(-1, $first, ...$others);
    }

    /**
     * The value that compares as `$direction` against all the others: 1 for the largest, -1 for the smallest.
     *
     * @template T of Unit
     *
     * @param  T  $first
     * @param  T  ...$others
     * @return T
     *
     * @throws IncompatibleUnitException If a value belongs to another family than this one.
     */
    protected static function extreme(int $direction, Unit $first, Unit ...$others): Unit
    {
        // Comparing checks the family of the others, but a lone value is never compared.
        if (static::familyOf($first::class) !== static::familyOf(static::class)) {
            throw new IncompatibleUnitException('Cannot compare '.$first::class.' because it does not belong to '.static::familyOf(static::class).'.');
        }

        $extreme = $first;

        foreach ($others as $other) {
            $extreme = $other->compareTo($extreme) === $direction ? $other : $extreme;
        }

        return $extreme;
    }
}
