<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\SerializesCastableAttributes;
use Illuminate\Database\Eloquent\Model;
use ReflectionClass;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Unit;
use TypeError;

/**
 * Stores a unit in a numeric column, always in the one unit the cast names:
 * `'weight' => AsUnit::of(Kilogram::class)`.
 *
 * Only an app that uses Eloquent ever loads this class, so the package needs no dependency on
 * Laravel for it.
 *
 * @implements CastsAttributes<Unit, Unit|float|int|string>
 */
final class AsUnit implements CastsAttributes, SerializesCastableAttributes
{
    /**
     * Eloquent would otherwise keep an assigned object and hand it back as it was, in pounds after
     * pounds were assigned to a kilogram column. A unit is immutable, so there is nothing to keep.
     */
    public bool $withoutObjectCaching = true;

    /**
     * @var class-string<Unit>
     */
    private string $unit;

    /**
     * @param  string  $unit  The unit the column holds its values in, as Laravel passes a cast parameter.
     *
     * @throws InvalidUnitException If the class is not a concrete unit.
     */
    public function __construct(string $unit)
    {
        if (is_a($unit, Unit::class, true) === false || new ReflectionClass($unit)->isAbstract()) {
            throw new InvalidUnitException("Cannot cast to $unit because it is not a unit.");
        }

        $this->unit = $unit;
    }

    /**
     * The cast for a column that holds its values in the given unit.
     *
     * @param  class-string<Unit>  $unit
     */
    public static function of(string $unit): string
    {
        return self::class.':'.$unit;
    }

    // -----------------

    /**
     * @param  array<string, mixed>  $attributes
     *
     * @throws TypeError If the column holds something other than a number.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Unit
    {
        return $value === null ? null : new ($this->unit)($this->number($value));
    }

    /**
     * @param  array<string, mixed>  $attributes
     *
     * @throws IncompatibleUnitException If the unit belongs to another family than the column's.
     * @throws TypeError If the value is neither a unit nor a number.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?float
    {
        if ($value === null) {
            return null;
        }

        return $value instanceof Unit ? $value->to($this->unit)->value : $this->number($value);
    }

    /**
     * The attribute as its JSON form, so `toArray()` holds plain data rather than objects.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function serialize(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value instanceof Unit ? $value->jsonSerialize() : $value;
    }

    // -----------------

    /**
     * @throws TypeError If the value is not a number or a numeric string.
     */
    private function number(mixed $value): float
    {
        if (is_numeric($value) === false) {
            throw new TypeError(sprintf('Cannot store %s in a %s column, which holds a number or a unit.', get_debug_type($value), $this->unit));
        }

        return (float) $value;
    }
}
