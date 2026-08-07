<?php

declare(strict_types=1);

use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Unit;

/**
 * Expects a converted value within a relative tolerance, because most units are
 * implemented with factors rounded to six significant digits.
 */
function expectUnitValue(float|int $actual, float|int $expected, float $tolerance = 1E-5): void
{
    expect($actual)->toEqualWithDelta($expected, abs($expected) * $tolerance + 1E-12);
}

/**
 * The contract every unit family is held to: each identifier resolves to its class, and
 * every unit round-trips through the family's base unit in both directions.
 *
 * Expected values are the real-world constants, not the rounded factors the units are
 * implemented with, so the tests pin physical correctness rather than the code. A family
 * whose factors are exact by definition can tighten `$tolerance`.
 *
 * @param  class-string<Unit>  $family  The abstract family under test.
 * @param  string  $baseUnit  The identifier of the family's base unit.
 * @param  array<string, array{string, class-string<Unit>}>  $identifiers  Every accepted identifier and the class it resolves to.
 * @param  array<string, array{string, class-string<Unit>, float|int, float|int}>  $conversions  A value per unit alongside its equivalent in the base unit.
 *
 * @throws IncompatibleUnitException
 * @throws InvalidUnitException
 */
function familyContract(string $family, string $baseUnit, array $identifiers, array $conversions, float $tolerance = 1E-5): void
{
    it('resolves every identifier to its class', function (string $identifier, string $class) use ($family) {
        expect($family::from(1, $identifier)::class)->toBe($class);
    })->with($identifiers);

    it('converts a unit to the base unit', function (string $identifier, string $class, float|int $value, float|int $base) use ($family, $baseUnit, $tolerance) {
        $unit = $family::from($value, $identifier);

        expect($unit::class)->toBe($class);
        expectUnitValue($unit->to($baseUnit)->value, $base, $tolerance);
    })->with($conversions);

    it('converts the base unit back to the unit', function (string $identifier, string $class, float|int $value, float|int $base) use ($family, $baseUnit, $tolerance) {
        $converted = $family::from($base, $baseUnit)->to($identifier);

        expect($converted::class)->toBe($class);
        expectUnitValue($converted->value, $value, $tolerance);
    })->with($conversions);
}
