<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use BadMethodCallException;
use Illuminate\Support\Number;
use JsonSerializable;
use Locale;
use NumberFormatter;
use ReflectionClass;
use Stringable;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TypeError;

abstract class Unit implements JsonSerializable, Stringable
{
    public readonly float $value;

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit;

    protected string $symbol = '';

    protected int $precision = 2;

    /**
     * Reused per locale, because constructing a formatter is most of what `format()` costs.
     *
     * @var array<string, NumberFormatter>
     */
    private static array $formatters = [];

    // -----------------

    final public function __construct(float|int $value)
    {
        $this->value = (float) $value;
    }

    /**
     * @param  array<int, mixed>  $parameters
     *
     * @throws InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     * @throws TypeError If the value passed to a magic from method is not a number.
     */
    public static function __callStatic(string $name, array $parameters = []): Unit
    {
        if (str_starts_with($name, 'from')) {
            $identifier = static::identifierFromMethod($name, 'from');

            if (static::classFromIdentifier($identifier) !== null) {
                $value = $parameters[0] ?? null;

                if (is_float($value) === false && is_int($value) === false) {
                    throw new TypeError(sprintf('Argument #1 ($value) passed to %s::%s() must be of type float|int, %s given.', static::class, $name, get_debug_type($value)));
                }

                return static::from($value, $identifier);
            }
        }

        throw new BadMethodCallException(sprintf('Method %s::%s does not exist.', static::class, $name));
    }

    /**
     * @param  array<int, mixed>  $parameters
     *
     * @throws InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     */
    public function __call(string $name, array $parameters = []): Unit
    {
        if (str_starts_with($name, 'to')) {
            $identifier = static::identifierFromMethod($name, 'to');

            if (static::classFromIdentifier($identifier) !== null) {
                return $this->to($identifier);
            }
        }

        throw new BadMethodCallException(sprintf('Method %s::%s does not exist.', static::class, $name));
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }

    /**
     * The value with its unit's symbol, which is also an identifier, so `from()` reads the pair back.
     *
     * @return array{value: float, unit: string}
     */
    public function jsonSerialize(): array
    {
        return ['value' => $this->value, 'unit' => $this->symbol];
    }

    // -----------------

    /**
     * Creates a unit instance from a given value and unit identifier.
     *
     * Called on a family, the given unit is returned as-is: Length::from(1000, 'm') is 1000 meters.
     * Called on a concrete unit, the value is converted into it: Kilometer::from(1000, 'm') is 1 kilometer.
     *
     * @param  float|int  $value  The value associated with the unit.
     * @param  string  $unit  The identifier of the unit, which can be a shorthand or fully qualified name.
     * @return Unit The created unit instance.
     *
     * @throws IncompatibleUnitException If the target unit is incompatible for conversion.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public static function from(float|int $value, string $unit): Unit
    {
        $unit = static::resolveUnitClass($unit);
        $family = static::familyOf(static::class);

        if (static::familyOf($unit) !== $family) {
            throw new IncompatibleUnitException('Cannot instantiate '.$unit.' as a unit object because it does not belong to '.$family.'.');
        }

        $instance = new $unit($value);

        if (static::class === $family || static::class === $unit) {
            return $instance;
        }

        return static::fromBase($instance->toBaseUnit()->value);
    }

    /**
     * Converts the current unit to the specified unit.
     *
     * @param  string  $unit  The target unit to convert to.
     * @return self An instance of the target unit holding the converted value, or this one when it is already in that unit.
     *
     * @throws IncompatibleUnitException If the source and target units are incompatible for conversion.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public function to(string $unit): self
    {
        $unit = static::resolveUnitClass($unit);

        // Already in that unit, and immutable, so the detour through the base unit would only add
        // float noise, or for a currency a rate to fetch.
        if ($unit === static::class) {
            return $this;
        }

        if (static::familyOf($unit) !== static::familyOf($this::class)) {
            throw new IncompatibleUnitException('Cannot convert from '.$this::class.' to '.$unit.'.');
        }

        return $unit::fromBase($this->toBaseUnit()->value);
    }

    /**
     * Creates an instance from a value expressed in the family's base unit.
     *
     * @param  float|int  $value  The value in the family's base unit.
     * @return static The created unit instance.
     */
    public static function fromBase(float|int $value): static
    {
        return new static((new static(0))->fromBaseValue($value));
    }

    /**
     * Resolves the family a unit belongs to, such as Length for Kilometer.
     *
     * @param  class-string<Unit>  $unit  The unit to resolve the family of.
     * @return class-string<Unit> The family the unit belongs to.
     */
    protected static function familyOf(string $unit): string
    {
        $parent = get_parent_class($unit);

        while ($parent !== false && $parent !== Unit::class && is_a($parent, Unit::class, true)) {
            $unit = $parent;
            $parent = get_parent_class($unit);
        }

        return $unit;
    }

    /**
     * Resolves a shorthand identifier or fully qualified class name to a unit class.
     *
     * Identifiers come from user input, so whitespace is normalized rather than matched
     * literally: the outside is stripped and interior runs collapse to the single space
     * the multi-word identifiers are registered with.
     *
     * Only a concrete unit resolves: a family such as Length is abstract, so naming one
     * is as much a mistake as naming a class that is not a unit at all.
     *
     * @param  string  $unit  The identifier of the unit, which can be a shorthand or fully qualified name.
     * @return class-string<Unit> The resolved unit class.
     *
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    protected static function resolveUnitClass(string $unit): string
    {
        $unit = static::squish($unit);

        if (str_contains($unit, '\\')) {
            if (is_a($unit, Unit::class, true) === false || new ReflectionClass($unit)->isAbstract()) {
                throw new InvalidUnitException("Unit $unit does not exist.");
            }

            return $unit;
        }

        return static::classFromIdentifier(strtolower($unit)) ?? throw new InvalidUnitException("Unit $unit does not exist.");
    }

    /**
     * Snake-cases the part of a magic method name that follows its prefix, so `toNauticalMiles()`
     * looks up the `nautical_miles` identifier.
     */
    protected static function identifierFromMethod(string $method, string $prefix): string
    {
        return strtolower((string) preg_replace('/(.)(?=[A-Z])/u', '$1_', substr($method, strlen($prefix))));
    }

    /**
     * Trims the ends and collapses interior whitespace runs — including the non-breaking kind —
     * to a single space.
     */
    protected static function squish(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    // -----------------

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

    // -----------------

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

    // -----------------

    /**
     * Formats the value with the specified precision and optionally appends the unit symbol.
     *
     * @param  bool  $symbol  Whether to append the unit symbol to the formatted value.
     * @param  int|null  $precision  The number of decimal places to format the value to.
     * @param  string|null  $locale  The locale to use for number formatting, or null for the default locale.
     * @return string The formatted value as a string.
     */
    public function format(bool $symbol = true, ?int $precision = null, ?string $locale = null): string
    {
        $locale ??= class_exists(Number::class) ? Number::defaultLocale() : Locale::getDefault();

        $formatter = self::$formatters[$locale] ??= new NumberFormatter($locale, NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision ?? $this->precision);

        // Rounded by `round()`, so a tie goes away from zero as it does there rather than to even as
        // intl would, and a value rounded to zero prints without a minus sign.
        $number = (string) $formatter->format($this->round($precision)->value);

        return $symbol ? rtrim($number.' '.$this->symbol) : $number;
    }

    // -----------------

    abstract protected function toBaseValue(float|int $value): float|int;

    abstract protected function fromBaseValue(float|int $value): float|int;

    /**
     * @return class-string<Unit>|null
     */
    abstract public static function classFromIdentifier(string $identifier): ?string;

    // -----------------

    /**
     * Converts the current value to its base unit representation.
     *
     * @return Unit The base unit of the current value.
     */
    public function toBaseUnit(): Unit
    {
        return new $this->baseUnit($this->toBaseValue($this->value));
    }
}
