<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use BadMethodCallException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Length\Meter;
use TimeKing\UnitConversions\Volume;
use TimeKing\UnitConversions\Volume\GallonUs;
use TypeError;

/**
 * The behavior every unit inherits from `Unit` — creation, conversion, magic methods,
 * arithmetic, rounding, formatting, and the exception paths — tested once for the whole
 * package rather than in each family.
 *
 * `Area` is the vehicle, not the subject: nothing here depends on it beyond needing some
 * concrete family with a base unit and a second unit to convert to. The per-family
 * contract lives in `ConversionTestCase`, and `Length` is the family it is exercised on
 * in `LengthTest` like any other.
 */
class UnitTest extends TestCase
{
    #[Test]
    public function it_creates_a_unit_from_a_shorthand_identifier(): void
    {
        $area = Area::from(5, 'ha');

        $this->assertInstanceOf(Hectare::class, $area);
        $this->assertSame(5.0, $area->value);
    }

    #[Test]
    public function it_creates_a_unit_through_the_magic_from_method(): void
    {
        $area = Area::fromSquareKilometers(2);

        $this->assertInstanceOf(SquareKilometer::class, $area);
        $this->assertSame(2.0, $area->value);
    }

    /**
     * Identifiers are matched against normalized input, not literally, because they exist to
     * take whatever a user typed or pasted: case is ignored, surrounding whitespace goes, and
     * interior runs collapse to the single space the multi-word identifiers are registered
     * with. A non-breaking space out of a document counts as whitespace.
     */
    #[Test]
    public function it_normalizes_whitespace_and_case_in_an_identifier(): void
    {
        $this->assertInstanceOf(Hectare::class, Area::from(1, "\u{00A0} HA \t"));

        // Volume, because no Area identifier has an interior space to collapse.
        $this->assertInstanceOf(GallonUs::class, Volume::from(1, 'US  gal'));
    }

    #[Test]
    public function it_converts_into_the_unit_when_created_on_a_concrete_class(): void
    {
        // On a family the value is taken as-is; on a concrete unit it is converted into it.
        $this->assertSame(2E6, Area::from(2E6, 'm2')->value);
        $this->assertSame(2.0, SquareKilometer::from(2E6, 'm2')->value);
    }

    // -----------------

    /**
     * The shared contract only converts through the base unit; this is the one hop
     * between two non-base units.
     */
    #[Test]
    public function it_converts_between_two_non_base_units(): void
    {
        $hectares = Area::fromSquareKilometers(1)->toHectares();

        $this->assertInstanceOf(Hectare::class, $hectares);
        $this->assertSame(100.0, $hectares->value);
    }

    #[Test]
    public function it_round_trips_a_value_back_to_its_original_unit(): void
    {
        $hectares = Area::fromHectares(3.5)
            ->toSquareKilometers()
            ->toHectares();

        $this->assertSame(3.5, $hectares->value);
    }

    #[Test]
    public function it_leaves_the_base_unit_unchanged_when_converting_to_itself(): void
    {
        $squareMeters = Area::fromSquareMeters(250)->toSquareMeters();

        $this->assertSame(250.0, $squareMeters->value);
    }

    // -----------------

    #[Test]
    public function it_formats_the_value_with_its_symbol(): void
    {
        $formatted = Area::fromSquareMeters(1234.5)->format(locale: 'en');

        $this->assertSame('1,234.50 m2', $formatted);
    }

    #[Test]
    public function it_formats_the_value_without_its_symbol(): void
    {
        $formatted = Area::fromHectares(10)->format(symbol: false, precision: 0, locale: 'en');

        $this->assertSame('10', $formatted);
    }

    #[Test]
    public function it_casts_to_a_string_using_the_raw_value(): void
    {
        $this->assertSame('7.25', (string) Area::fromHectares(7.25));
    }

    // -----------------

    #[Test]
    public function it_adds_a_bare_number_and_another_unit(): void
    {
        // A bare number is taken to be in this unit.
        $this->assertSame(1.5, Area::fromHectares(1)->add(0.5)->value);

        // A unit of the same family is converted into this unit first.
        $sum = Area::fromHectares(1)->add(Area::fromSquareMeters(5000));

        $this->assertInstanceOf(Hectare::class, $sum);
        $this->assertSame(1.5, $sum->value);
    }

    #[Test]
    public function it_subtracts_a_bare_number_and_another_unit(): void
    {
        $this->assertSame(0.5, Area::fromHectares(1)->subtract(0.5)->value);

        $difference = Area::fromHectares(1)->subtract(Area::fromSquareMeters(5000));

        $this->assertInstanceOf(Hectare::class, $difference);
        $this->assertSame(0.5, $difference->value);
    }

    #[Test]
    public function it_rounds_to_the_units_own_precision_by_default(): void
    {
        $area = Area::fromSquareMeters(1234.5678);

        $this->assertSame(1234.57, $area->round()->value);
        $this->assertSame(1235.0, $area->round(0)->value);
    }

    // -----------------

    #[Test]
    public function it_throws_when_the_identifier_does_not_exist(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::from(1, 'parsec');
    }

    #[Test]
    public function it_throws_when_converting_to_an_unknown_identifier(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::fromSquareMeters(1)->to('parsec');
    }

    #[Test]
    public function it_throws_when_a_fully_qualified_class_is_not_a_unit(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::from(1, self::class);
    }

    /**
     * A family is abstract, so naming one where a unit belongs is a mistake like any
     * other unresolvable name rather than a failed instantiation.
     */
    #[Test]
    public function it_throws_when_a_fully_qualified_class_is_a_family(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::from(1, Area::class);
    }

    #[Test]
    public function it_throws_when_converting_to_a_family(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::fromSquareMeters(1)->to(Area::class);
    }

    #[Test]
    public function it_throws_when_instantiating_a_unit_from_another_family(): void
    {
        $this->expectException(IncompatibleUnitException::class);

        Area::from(1, Meter::class);
    }

    #[Test]
    public function it_throws_when_converting_to_a_unit_from_another_family(): void
    {
        $this->expectException(IncompatibleUnitException::class);

        Area::fromSquareMeters(1)->to(Meter::class);
    }

    #[Test]
    public function it_throws_when_adding_a_unit_from_another_family(): void
    {
        $this->expectException(IncompatibleUnitException::class);

        Area::fromHectares(1)->add(new Meter(5));
    }

    // -----------------

    /**
     * The method name is resolved at runtime, which is the whole point: `__call` has to
     * reject anything it cannot map to a unit, not just names that look unrelated.
     */
    #[Test]
    #[DataProvider('unsupportedMethods')]
    public function it_throws_on_an_unsupported_magic_method(string $method): void
    {
        $this->expectException(BadMethodCallException::class);

        Area::fromHectares(1)->{$method}();
    }

    #[Test]
    #[DataProvider('unsupportedMethods')]
    public function it_throws_on_an_unsupported_static_magic_method(string $method): void
    {
        $this->expectException(BadMethodCallException::class);

        Area::{$method}(1);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unsupportedMethods(): array
    {
        return [
            'unrelated name' => ['wibble'],
            'unknown target unit' => ['toParsecs'],
            'unknown source unit' => ['fromParsecs'],
        ];
    }

    /**
     * The magic from methods take their value straight from `__callStatic`'s untyped
     * parameter list, so the number check the signature would normally do is done by hand.
     * `__callStatic` is called directly here because the `@method` docblocks are typed,
     * so a non-numeric call through `Area::fromHectares()` would not get past PHPStan.
     *
     * @param  array<int, mixed>  $parameters
     */
    #[Test]
    #[DataProvider('nonNumericValues')]
    public function it_throws_on_a_magic_from_method_without_a_numeric_value(array $parameters): void
    {
        $this->expectException(TypeError::class);

        Area::__callStatic('fromHectares', $parameters);
    }

    /**
     * @return array<string, array{array<int, mixed>}>
     */
    public static function nonNumericValues(): array
    {
        return [
            'no value' => [[]],
            'numeric string' => [['5']],
            'null' => [[null]],
            'unit object' => [[Area::fromHectares(1)]],
        ];
    }
}
