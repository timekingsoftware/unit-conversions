<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Unit;

/**
 * The contract every unit family is held to: each identifier resolves to its class, and every unit
 * round-trips through the family's base unit in both directions.
 *
 * Expected values are the real-world constants, not the rounded factors the units are implemented
 * with, so the tests pin physical correctness rather than the code. A family whose factors are exact
 * by definition can tighten `$tolerance`.
 */
abstract class FamilyTestCase extends TestCase
{
    /**
     * The abstract family under test.
     *
     * @var class-string<Unit>
     */
    protected string $family;

    /**
     * The identifier of the family's base unit.
     */
    protected string $baseUnit;

    /**
     * The relative difference a converted value may have, because most units are implemented with
     * factors rounded to six significant digits.
     */
    protected float $tolerance = 1E-5;

    // -----------------

    /**
     * Every accepted identifier and the class it resolves to.
     *
     * @return array<string, array{string, class-string<Unit>}>
     */
    abstract public static function identifiers(): array;

    /**
     * A value per unit alongside its equivalent in the base unit.
     *
     * @return array<string, array{string, class-string<Unit>, float|int, float|int}>
     */
    abstract public static function conversions(): array;

    // -----------------

    #[DataProvider('identifiers')]
    public function test_resolves_every_identifier_to_its_class(string $identifier, string $class): void
    {
        $this->assertSame($class, $this->family::from(1, $identifier)::class);
    }

    // Without its `default => null` arm, an unknown identifier escapes as an UnhandledMatchError.
    public function test_rejects_an_identifier_of_no_unit(): void
    {
        $this->expectException(InvalidUnitException::class);

        $this->family::from(1, 'no such unit');
    }

    #[DataProvider('conversions')]
    public function test_converts_a_unit_to_the_base_unit(string $identifier, string $class, float|int $value, float|int $base): void
    {
        $unit = $this->family::from($value, $identifier);

        $this->assertSame($class, $unit::class);
        $this->assertUnitValue($base, $unit->to($this->baseUnit)->value);
    }

    #[DataProvider('conversions')]
    public function test_converts_the_base_unit_back_to_the_unit(string $identifier, string $class, float|int $value, float|int $base): void
    {
        $converted = $this->family::from($base, $this->baseUnit)->to($identifier);

        $this->assertSame($class, $converted::class);
        $this->assertUnitValue($value, $converted->value);
    }

    // -----------------

    /**
     * Asserts a converted value within the family's relative tolerance.
     */
    protected function assertUnitValue(float|int $expected, float|int $actual): void
    {
        $this->assertEqualsWithDelta($expected, $actual, abs($expected) * $this->tolerance + 1E-12);
    }
}
