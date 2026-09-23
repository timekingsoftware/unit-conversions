<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use BadMethodCallException;
use Closure;
use Illuminate\Support\Number;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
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
 * contract lives in `FamilyTestCase`, and `Area` is exercised through it in `AreaTest`
 * like any other family.
 */
final class UnitTest extends TestCase
{
    /**
     * @return array<string, array{Closure}>
     */
    public static function unresolvableNames(): array
    {
        return [
            'unknown identifier' => [fn () => Area::from(1, 'parsec')],
            'unknown conversion target' => [fn () => Area::fromSquareMeters(1)->to('parsec')],
            'a class that is not a unit' => [fn () => Area::from(1, stdClass::class)],
            // A family is abstract, so naming one where a unit belongs is a mistake like any
            // other unresolvable name rather than a failed instantiation.
            'a family instead of a unit' => [fn () => Area::from(1, Area::class)],
            'a family as conversion target' => [fn () => Area::fromSquareMeters(1)->to(Area::class)],
        ];
    }

    /**
     * @return array<string, array{Closure}>
     */
    public static function unitsFromAnotherFamily(): array
    {
        return [
            'instantiating' => [fn () => Area::from(1, Meter::class)],
            'converting to' => [fn () => Area::fromSquareMeters(1)->to(Meter::class)],
            'adding' => [fn () => Area::fromHectares(1)->add(new Meter(5))],
        ];
    }

    /**
     * The method name is resolved at runtime, which is the whole point: the magic methods have
     * to reject anything they cannot map to a unit, not just names that look unrelated.
     *
     * @return array<string, array{string}>
     */
    public static function unmappedMagicMethods(): array
    {
        return [
            'unrelated name' => ['wibble'],
            'unknown target unit' => ['toParsecs'],
            'unknown source unit' => ['fromParsecs'],
        ];
    }

    /**
     * Each row is the parameter list itself.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function nonNumericParameters(): array
    {
        return [
            'no value' => [],
            'numeric string' => ['5'],
            'null' => [null],
            'unit object' => [Area::fromHectares(1)],
        ];
    }

    // -----------------

    public function test_creates_a_unit_from_a_shorthand_identifier(): void
    {
        $area = Area::from(5, 'ha');

        $this->assertSame(Hectare::class, $area::class);
        $this->assertSame(5.0, $area->value);
    }

    public function test_creates_a_unit_through_the_magic_from_method(): void
    {
        $area = Area::fromSquareKilometers(2);

        $this->assertSame(SquareKilometer::class, $area::class);
        $this->assertSame(2.0, $area->value);
    }

    public function test_normalizes_whitespace_and_case_in_an_identifier(): void
    {
        // Identifiers exist to take whatever a user typed or pasted: case is ignored, surrounding
        // whitespace goes — a non-breaking space out of a document included — and interior runs
        // collapse to the single space the multi-word identifiers are registered with.
        $this->assertSame(Hectare::class, Area::from(1, "\u{00A0} HA \t")::class);

        // Volume, because no Area identifier has an interior space to collapse.
        $this->assertSame(GallonUs::class, Volume::from(1, 'US  gal')::class);
    }

    public function test_converts_into_the_unit_when_created_on_a_concrete_class(): void
    {
        // On a family the value is taken as-is; on a concrete unit it is converted into it.
        $this->assertSame(2E6, Area::from(2E6, 'm2')->value);
        $this->assertSame(2.0, SquareKilometer::from(2E6, 'm2')->value);
    }

    // -----------------

    // The family contract only converts through the base unit; this is the one hop between
    // two non-base units.
    public function test_converts_between_two_non_base_units(): void
    {
        $hectares = Area::fromSquareKilometers(1)->toHectares();

        $this->assertSame(Hectare::class, $hectares::class);
        $this->assertSame(100.0, $hectares->value);
    }

    public function test_round_trips_a_value_back_to_its_original_unit(): void
    {
        $this->assertSame(3.5, Area::fromHectares(3.5)->toSquareKilometers()->toHectares()->value);
    }

    public function test_leaves_the_base_unit_unchanged_when_converting_to_itself(): void
    {
        $this->assertSame(250.0, Area::fromSquareMeters(250)->toSquareMeters()->value);
    }

    // -----------------

    public function test_formats_the_value_with_its_symbol(): void
    {
        $this->assertSame('1,234.50 m2', Area::fromSquareMeters(1234.5)->format(locale: 'en'));
    }

    public function test_formats_the_value_without_its_symbol(): void
    {
        $this->assertSame('10', Area::fromHectares(10)->format(symbol: false, precision: 0, locale: 'en'));
    }

    // intl rounds a tie to even by default, which would print 2.5 as "2" where round() gives 3.
    public function test_rounds_a_tie_away_from_zero_as_round_does(): void
    {
        $this->assertSame('3', Area::fromHectares(2.5)->format(symbol: false, precision: 0, locale: 'en'));
        $this->assertSame('-3', Area::fromHectares(-2.5)->format(symbol: false, precision: 0, locale: 'en'));
        $this->assertSame(3.0, Area::fromHectares(2.5)->round(0)->value);
    }

    // French groups digits with a narrow no-break space, which appending the symbol must leave alone.
    public function test_keeps_the_spacing_the_locale_groups_digits_with(): void
    {
        $number = Area::fromSquareMeters(1234.5)->format(symbol: false, locale: 'fr');

        $this->assertSame($number.' m2', Area::fromSquareMeters(1234.5)->format(locale: 'fr'));
    }

    public function test_follows_the_locale_laravel_is_set_to(): void
    {
        $this->assertSame('1.234,50 m2', Number::withLocale('nl', fn () => Area::fromSquareMeters(1234.5)->format()));
    }

    public function test_casts_to_a_string_using_the_raw_value(): void
    {
        $this->assertSame('7.25', (string) Area::fromHectares(7.25));
    }

    // -----------------

    public function test_adds_a_bare_number_and_another_unit(): void
    {
        // A bare number is taken to be in this unit.
        $this->assertSame(1.5, Area::fromHectares(1)->add(0.5)->value);

        // A unit of the same family is converted into this unit first.
        $sum = Area::fromHectares(1)->add(Area::fromSquareMeters(5000));

        $this->assertSame(Hectare::class, $sum::class);
        $this->assertSame(1.5, $sum->value);
    }

    public function test_subtracts_a_bare_number_and_another_unit(): void
    {
        $this->assertSame(0.5, Area::fromHectares(1)->subtract(0.5)->value);

        $difference = Area::fromHectares(1)->subtract(Area::fromSquareMeters(5000));

        $this->assertSame(Hectare::class, $difference::class);
        $this->assertSame(0.5, $difference->value);
    }

    public function test_rounds_to_the_units_own_precision_by_default(): void
    {
        $area = Area::fromSquareMeters(1234.5678);

        $this->assertSame(1234.57, $area->round()->value);
        $this->assertSame(1235.0, $area->round(0)->value);
    }

    // -----------------

    #[DataProvider('unresolvableNames')]
    public function test_rejects_a_name_that_resolves_to_no_unit(Closure $call): void
    {
        $this->expectException(InvalidUnitException::class);

        $call();
    }

    #[DataProvider('unitsFromAnotherFamily')]
    public function test_rejects_a_unit_from_another_family(Closure $call): void
    {
        $this->expectException(IncompatibleUnitException::class);

        $call();
    }

    #[DataProvider('unmappedMagicMethods')]
    public function test_rejects_a_magic_method_on_an_instance_that_maps_to_no_unit(string $method): void
    {
        $this->expectException(BadMethodCallException::class);

        Area::fromHectares(1)->{$method}();
    }

    #[DataProvider('unmappedMagicMethods')]
    public function test_rejects_a_static_magic_method_that_maps_to_no_unit(string $method): void
    {
        $this->expectException(BadMethodCallException::class);

        Area::{$method}(1);
    }

    /**
     * The magic from methods take their value straight from `__callStatic`'s untyped parameter
     * list, so the number check the signature would normally do is done by hand. `__callStatic`
     * is called directly here because the `@method` docblocks are typed, so a non-numeric call
     * through `Area::fromHectares()` would not get past PHPStan.
     */
    #[DataProvider('nonNumericParameters')]
    public function test_rejects_a_magic_from_method_without_a_numeric_value(mixed ...$parameters): void
    {
        $this->expectException(TypeError::class);

        Area::__callStatic('fromHectares', array_values($parameters));
    }
}
