<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TimeKing\UnitConversions\Unit;

/**
 * Shared contract for every unit family: each identifier resolves to its class, and
 * every unit round-trips through the family's base unit in both directions.
 *
 * Expected values are the real-world constants, not the rounded factors the units
 * are implemented with, so the tests pin physical correctness rather than the code.
 */
abstract class ConversionTestCase extends TestCase
{
    /**
     * @return class-string<Unit> The abstract family under test.
     */
    abstract protected static function family(): string;

    /**
     * The identifier of the family's base unit.
     */
    abstract protected static function baseIdentifier(): string;

    /**
     * Every accepted identifier and the class it resolves to.
     *
     * @return array<string, array{string, class-string<Unit>}>
     */
    abstract public static function identifiers(): array;

    /**
     * A value per unit alongside its equivalent expressed in the base unit.
     *
     * @return array<string, array{string, class-string<Unit>, float|int, float|int}>
     */
    abstract public static function conversions(): array;

    // -----------------

    /**
     * @param  class-string<Unit>  $class
     */
    #[Test]
    #[DataProvider('identifiers')]
    public function it_resolves_every_identifier_to_its_class(string $identifier, string $class): void
    {
        $family = static::family();

        $this->assertInstanceOf($class, $family::from(1, $identifier));
    }

    /**
     * @param  class-string<Unit>  $class
     */
    #[Test]
    #[DataProvider('conversions')]
    public function it_converts_a_unit_to_the_base_unit(string $identifier, string $class, float|int $value, float|int $base): void
    {
        $family = static::family();

        $unit = $family::from($value, $identifier);

        $this->assertInstanceOf($class, $unit);
        $this->assertUnitValue($base, $unit->to(static::baseIdentifier())->value);
    }

    /**
     * @param  class-string<Unit>  $class
     */
    #[Test]
    #[DataProvider('conversions')]
    public function it_converts_the_base_unit_back_to_the_unit(string $identifier, string $class, float|int $value, float|int $base): void
    {
        $family = static::family();

        $converted = $family::from($base, static::baseIdentifier())->to($identifier);

        $this->assertInstanceOf($class, $converted);
        $this->assertUnitValue($value, $converted->value);
    }

    // -----------------

    /**
     * Asserts a converted value within a relative tolerance, because the units are
     * implemented with factors rounded to six significant digits.
     */
    protected function assertUnitValue(float|int $expected, float|int $actual): void
    {
        $this->assertEqualsWithDelta($expected, $actual, abs($expected) * 1E-5 + 1E-12);
    }
}
