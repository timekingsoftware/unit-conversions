<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use BadMethodCallException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Area\Acre;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareCentimeter;
use TimeKing\UnitConversions\Area\SquareDecimeter;
use TimeKing\UnitConversions\Area\SquareFoot;
use TimeKing\UnitConversions\Area\SquareInch;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Area\SquareMeter;
use TimeKing\UnitConversions\Area\SquareMile;
use TimeKing\UnitConversions\Area\SquareMillimeter;
use TimeKing\UnitConversions\Area\SquareYard;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Length\Meter;
use TypeError;

class AreaTest extends TestCase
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
     * @param  class-string<Area>  $class
     */
    #[Test]
    #[DataProvider('areaIdentifiers')]
    public function it_resolves_every_area_identifier_to_its_class(string $identifier, string $class): void
    {
        $this->assertInstanceOf($class, Area::from(1, $identifier));
    }

    /**
     * Every accepted identifier and the class it resolves to.
     *
     * @return array<string, array{string, class-string<Area>}>
     */
    public static function areaIdentifiers(): array
    {
        return [
            'hectare symbol' => ['ha', Hectare::class],
            'hectare plural' => ['hectares', Hectare::class],
            'square kilometer symbol' => ['km2', SquareKilometer::class],
            'square kilometer snake' => ['square_kilometers', SquareKilometer::class],
            'square meter symbol' => ['m2', SquareMeter::class],
            'square meter snake' => ['square_meters', SquareMeter::class],
            'square decimeter symbol' => ['dm2', SquareDecimeter::class],
            'square decimeter snake' => ['square_decimeters', SquareDecimeter::class],
            'square centimeter symbol' => ['cm2', SquareCentimeter::class],
            'square centimeter snake' => ['square_centimeters', SquareCentimeter::class],
            'square millimeter symbol' => ['mm2', SquareMillimeter::class],
            'square millimeter snake' => ['square_millimeters', SquareMillimeter::class],
            'square mile symbol' => ['mi2', SquareMile::class],
            'square mile snake' => ['square_miles', SquareMile::class],
            'acre symbol' => ['ac', Acre::class],
            'acre plural' => ['acres', Acre::class],
            'square yard symbol' => ['yd2', SquareYard::class],
            'square yard snake' => ['square_yards', SquareYard::class],
            'square foot symbol' => ['ft2', SquareFoot::class],
            'square foot snake' => ['square_feet', SquareFoot::class],
            'square inch symbol' => ['in2', SquareInch::class],
            'square inch snake' => ['square_inches', SquareInch::class],
        ];
    }

    /**
     * @param  class-string<Area>  $class
     */
    #[Test]
    #[DataProvider('areaConversions')]
    public function it_converts_every_area_unit_through_square_meters(string $identifier, string $class, float|int $value, float $squareMeters): void
    {
        $toBase = Area::from($value, $identifier)->toSquareMeters();

        $this->assertEqualsWithDelta($squareMeters, $toBase->value, abs($squareMeters) * 1E-9);

        $fromBase = Area::from($squareMeters, 'm2')->to($identifier);

        $this->assertInstanceOf($class, $fromBase);
        $this->assertEqualsWithDelta($value, $fromBase->value, abs($value) * 1E-9);
    }

    /**
     * One of each unit expressed in square meters, using the exact defined constants.
     *
     * @return array<string, array{string, class-string<Area>, float|int, float}>
     */
    public static function areaConversions(): array
    {
        return [
            'square kilometer' => ['km2', SquareKilometer::class, 1, 1E6],
            'hectare' => ['ha', Hectare::class, 1, 1E4],
            'square meter' => ['m2', SquareMeter::class, 1, 1.0],
            'square decimeter' => ['dm2', SquareDecimeter::class, 1, 1E-2],
            'square centimeter' => ['cm2', SquareCentimeter::class, 1, 1E-4],
            'square millimeter' => ['mm2', SquareMillimeter::class, 1, 1E-6],
            'square mile' => ['mi2', SquareMile::class, 1, 2589988.110336],
            // The international acre of 4840 square yards.
            'acre' => ['ac', Acre::class, 1, 4046.8564224],
            'square yard' => ['yd2', SquareYard::class, 1, 0.83612736],
            'square foot' => ['ft2', SquareFoot::class, 1, 0.09290304],
            'square inch' => ['in2', SquareInch::class, 1, 0.00064516],
        ];
    }

    #[Test]
    public function it_converts_hectares_to_square_meters(): void
    {
        $squareMeters = Area::fromHectares(1)->toSquareMeters();

        $this->assertInstanceOf(SquareMeter::class, $squareMeters);
        $this->assertSame(1E4, $squareMeters->value);
    }

    #[Test]
    public function it_converts_square_kilometers_to_hectares(): void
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

    #[Test]
    public function it_throws_when_the_identifier_does_not_exist(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::from(1, 'parsec');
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
    public function it_throws_when_converting_to_an_unknown_identifier(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::fromSquareMeters(1)->to('parsec');
    }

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

    #[Test]
    public function it_converts_into_the_unit_when_created_on_a_concrete_class(): void
    {
        // On a family the value is taken as-is; on a concrete unit it is converted into it.
        $this->assertSame(2E6, Area::from(2E6, 'm2')->value);
        $this->assertSame(2.0, SquareKilometer::from(2E6, 'm2')->value);
    }

    #[Test]
    public function it_throws_when_a_fully_qualified_class_is_not_a_unit(): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::from(1, self::class);
    }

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
    public function it_throws_when_adding_a_unit_from_another_family(): void
    {
        $this->expectException(IncompatibleUnitException::class);

        Area::fromHectares(1)->add(new Meter(5));
    }

    #[Test]
    public function it_rounds_to_the_units_own_precision_by_default(): void
    {
        $area = Area::fromSquareMeters(1234.5678);

        $this->assertSame(1234.57, $area->round()->value);
        $this->assertSame(1235.0, $area->round(0)->value);
    }
}
