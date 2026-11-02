<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use BadMethodCallException;
use Closure;
use DivisionByZeroError;
use Illuminate\Support\Number;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use stdClass;
use Throwable;
use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Area\SquareMeter;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Exceptions\UnitConversionException;
use TimeKing\UnitConversions\Length\Meter;
use TimeKing\UnitConversions\Unit;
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
            'comparing' => [fn () => Area::fromHectares(1)->isEqualTo(new Meter(5))],
            'taking the smallest' => [fn () => Area::min(Area::fromHectares(1), new Meter(5))],
            // Nothing to compare a single value with, so its family is checked on its own.
            'taking the largest of one' => [fn () => Area::max(new Meter(5))],
            'dividing by' => [fn () => Area::fromHectares(1)->divide(new Meter(5))],
            'summing' => [fn () => Area::sum(Area::fromHectares(1), new Meter(5))],
            'averaging one' => [fn () => Area::average(new Meter(5))],
            'parsing' => [fn () => Area::parse('5 '.Meter::class, 'en')],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unparsableValues(): array
    {
        return [
            'no number' => ['ha'],
            'no unit' => ['1.5'],
            'nothing at all' => [' '],
            'an unknown unit' => ['1.5 parsec'],
            'a unit after text' => ['about 1.5 ha'],
        ];
    }

    /**
     * Each row is formatted in a locale and read back in the same one.
     *
     * @return array<string, array{string}>
     */
    public static function locales(): array
    {
        return [
            'English' => ['en'],
            'Dutch' => ['nl'],
            // Groups digits with a narrow no-break space.
            'French' => ['fr'],
            // Groups digits with an apostrophe.
            'Swiss German' => ['de-CH'],
        ];
    }

    /**
     * Each call provokes one of the package's own exceptions, and the standard exception it extends.
     *
     * @return array<string, array{Closure, class-string<Throwable>}>
     */
    public static function packageFailures(): array
    {
        return [
            'unknown unit' => [fn () => Area::from(1, 'parsec'), InvalidArgumentException::class],
            'unit from another family' => [fn () => Area::fromSquareMeters(1)->to(Meter::class), InvalidArgumentException::class],
        ];
    }

    /**
     * @return array<string, array{Closure}>
     */
    public static function divisionsByZero(): array
    {
        return [
            'by the number zero' => [fn () => Area::fromHectares(1)->divide(0)],
            'by a value of zero' => [fn () => Area::fromHectares(1)->divide(Area::fromSquareMeters(0))],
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

    public function test_parses_a_number_followed_by_a_unit(): void
    {
        $this->assertEquals(new Hectare(1.5), Area::parse('1.5 ha', 'en'));
        $this->assertEquals(new Hectare(1.5), Area::parse('1.5ha', 'en'));
        $this->assertEquals(new Hectare(-2.0), Area::parse("\u{00A0} -2  HECTARES \t", 'en'));
    }

    public function test_parses_the_number_as_the_locale_writes_it(): void
    {
        $this->assertEquals(new SquareMeter(1234.5), Area::parse('1.234,5 m2', 'nl'));
    }

    public function test_parses_in_the_locale_laravel_is_set_to(): void
    {
        $this->assertEquals(new Hectare(1.5), Number::withLocale('nl', fn () => Area::parse('1,5 ha')));
    }

    public function test_converts_a_parsed_value_into_the_unit_it_is_called_on(): void
    {
        $this->assertEquals(new Hectare(1.5), Hectare::parse('15000 m2', 'en'));
    }

    #[DataProvider('locales')]
    public function test_reads_back_what_format_writes(string $locale): void
    {
        $area = Area::fromSquareMeters(-1234567.5);

        $this->assertEquals($area, Area::parse($area->format(locale: $locale), $locale));
    }

    #[DataProvider('unparsableValues')]
    public function test_rejects_a_value_it_cannot_read_as_a_number_and_a_unit(string $value): void
    {
        $this->expectException(InvalidUnitException::class);

        Area::parse($value, 'en');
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

    public function test_converts_to_its_base_unit(): void
    {
        $base = Area::fromHectares(1.5)->toBaseUnit();

        $this->assertSame([SquareMeter::class, 15000.0], [$base::class, $base->value]);
    }

    // PHP class names are case-insensitive, so any spelling names the unit it declares.
    public function test_takes_a_class_name_in_any_case_as_the_unit_it_names(): void
    {
        $hectares = Area::fromHectares(1);

        $this->assertSame($hectares, $hectares->to(strtoupper(Hectare::class)));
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

    public function test_formats_for_the_locale_it_is_given(): void
    {
        $this->assertSame('1.234,50 m2', Area::fromSquareMeters(1234.5)->format(locale: 'nl'));
    }

    public function test_formats_the_value_without_its_symbol(): void
    {
        $this->assertSame('10', Area::fromHectares(10)->format(symbol: false, precision: 0, locale: 'en'));
    }

    // Rounded to zero from below, a float keeps its sign, and "-0.00" is not a value anyone means.
    public function test_formats_a_value_that_rounds_to_zero_without_a_minus_sign(): void
    {
        $this->assertSame('0.00 ha', Area::fromHectares(-0.001)->format(locale: 'en'));
        $this->assertSame('0', Area::fromHectares(-0.4)->format(symbol: false, precision: 0, locale: 'en'));
        $this->assertSame('-0.01 ha', Area::fromHectares(-0.005)->format(locale: 'en'));
    }

    public function test_rounds_a_value_to_zero_without_a_minus_sign(): void
    {
        $this->assertSame('0', (string) Area::fromHectares(-0.001)->round());
        $this->assertSame('-0.01', (string) Area::fromHectares(-0.005)->round());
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

    // A locale can come from a request, so a long-running worker must not keep a formatter for every one.
    public function test_keeps_only_a_few_formatters_however_many_locales_it_formats_for(): void
    {
        for ($i = 0; $i < 100; $i++) {
            Area::fromHectares(1)->format(locale: "en-x-$i");
        }

        $this->assertCount(16, (array) new ReflectionProperty(Unit::class, 'formatters')->getValue());
        $this->assertSame('1.00 ha', Area::fromHectares(1)->format(locale: 'en-x-99'));
    }

    // The same goes for parsing, which shares format()'s formatters, and for naming a unit.
    public function test_keeps_only_a_few_formatters_however_many_locales_it_parses_and_names_units_in(): void
    {
        for ($i = 0; $i < 100; $i++) {
            Area::parse('1 ha', "en-x-$i");
            Area::fromHectares(1)->formatLong(locale: "en-x-$i");
        }

        $this->assertCount(16, (array) new ReflectionProperty(Unit::class, 'formatters')->getValue());
        $this->assertCount(16, (array) new ReflectionProperty(Unit::class, 'messageFormatters')->getValue());
        $this->assertSame('1.00 hectares', Area::fromHectares(1)->formatLong(locale: 'en-x-99'));
    }

    public function test_follows_the_locale_laravel_is_set_to(): void
    {
        $this->assertSame('1.234,50 m2', Number::withLocale('nl', fn () => Area::fromSquareMeters(1234.5)->format()));
    }

    public function test_formats_the_value_with_its_name_in_the_locales_language(): void
    {
        $this->assertSame('1,234.50 square meters', Area::fromSquareMeters(1234.5)->formatLong(locale: 'en'));
        $this->assertSame('1.234,50 vierkante meter', Area::fromSquareMeters(1234.5)->formatLong(locale: 'nl'));
        $this->assertSame('1,50 hectare', Number::withLocale('nl', fn () => Area::fromHectares(1.5)->formatLong()));
    }

    // CLDR's plural rules count the visible decimals, so 1.00 is plural in English and 1 is not.
    public function test_names_the_unit_in_the_plural_the_number_takes(): void
    {
        $this->assertSame('1 hectare', Area::fromHectares(1)->formatLong(precision: 0, locale: 'en'));
        $this->assertSame('1.00 hectares', Area::fromHectares(1)->formatLong(locale: 'en'));
        $this->assertSame('2 hectares', Area::fromHectares(2)->formatLong(precision: 0, locale: 'en'));
    }

    public function test_rounds_the_named_value_as_format_does(): void
    {
        $this->assertSame('3 hectares', Area::fromHectares(2.5)->formatLong(precision: 0, locale: 'en'));
        $this->assertSame('0.00 hectares', Area::fromHectares(-0.001)->formatLong(locale: 'en'));
    }

    public function test_serializes_to_json_as_its_value_and_symbol(): void
    {
        $this->assertSame('{"value":1.5,"unit":"ha"}', json_encode(Area::fromHectares(1.5)));

        // The symbol is an identifier as well, so from() reads the pair back.
        ['value' => $value, 'unit' => $unit] = Area::fromHectares(1.5)->jsonSerialize();

        $this->assertEquals(Area::fromHectares(1.5), Area::from($value, $unit));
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

    public function test_compares_values_in_different_units(): void
    {
        $this->assertSame(0, Area::fromHectares(1)->compareTo(Area::fromSquareMeters(10000)));
        $this->assertSame(-1, Area::fromHectares(1)->compareTo(Area::fromSquareKilometers(1)));
        $this->assertSame(1, Area::fromSquareKilometers(1)->compareTo(Area::fromHectares(1)));
    }

    public function test_compares_with_a_bare_number_in_its_own_unit(): void
    {
        $this->assertSame(1, Area::fromHectares(2)->compareTo(1));
        $this->assertSame(0, Area::fromHectares(2)->compareTo(2.0));
    }

    // 0.1 + 0.2 is 0.30000000000000004 as a float; a millionth of a hectare is a real difference.
    public function test_treats_values_within_float_noise_as_equal(): void
    {
        $this->assertTrue(Area::fromHectares(0.1 + 0.2)->isEqualTo(Area::fromHectares(0.3)));
        $this->assertFalse(Area::fromHectares(1)->isEqualTo(Area::fromHectares(1.000001)));

        // Relative to nothing, no difference is noise.
        $this->assertTrue(Area::fromHectares(0)->isEqualTo(0));
        $this->assertFalse(Area::fromHectares(0)->isEqualTo(1E-300));
    }

    public function test_answers_every_ordering_question_the_way_compare_to_does(): void
    {
        $hectare = Area::fromHectares(1);
        $same = Area::fromSquareMeters(10000);
        $larger = Area::fromSquareKilometers(1);

        $this->assertTrue($hectare->isEqualTo($same));
        $this->assertFalse($hectare->isEqualTo($larger));

        $this->assertTrue($larger->isGreaterThan($hectare));
        $this->assertFalse($hectare->isGreaterThan($same));

        $this->assertTrue($hectare->isGreaterThanOrEqualTo($same));
        $this->assertFalse($hectare->isGreaterThanOrEqualTo($larger));

        $this->assertTrue($hectare->isLessThan($larger));
        $this->assertFalse($hectare->isLessThan($same));

        $this->assertTrue($hectare->isLessThanOrEqualTo($same));
        $this->assertFalse($larger->isLessThanOrEqualTo($hectare));
    }

    public function test_sorts_values_in_mixed_units_with_compare_to(): void
    {
        $areas = [Area::fromSquareKilometers(1), Area::fromHectares(50), Area::fromSquareMeters(5000)];

        usort($areas, fn (Area $a, Area $b): int => $a->compareTo($b));

        $this->assertSame(['0.5 ha' => 5000.0, '50 ha' => 50.0, '100 ha' => 1.0], [
            '0.5 ha' => $areas[0]->value,
            '50 ha' => $areas[1]->value,
            '100 ha' => $areas[2]->value,
        ]);
    }

    public function test_takes_the_largest_and_the_smallest_as_they_were_passed(): void
    {
        $hectare = Area::fromHectares(1);
        $same = Area::fromSquareMeters(10000);
        $larger = Area::fromSquareKilometers(1);

        $this->assertSame($larger, Area::max($hectare, $larger, $same));
        $this->assertSame($larger, Area::max($larger));

        // The first of two equal values wins.
        $this->assertSame($hectare, Area::min($hectare, $larger, $same));
        $this->assertSame($hectare, Area::min($larger, $hectare));
        $this->assertSame($same, Area::min($same, $hectare));
    }

    public function test_multiplies_and_divides_by_a_number_in_its_own_unit(): void
    {
        $doubled = Area::fromHectares(3)->multiply(2);
        $quartered = Area::fromHectares(3)->divide(4);

        $this->assertSame([Hectare::class, 6.0], [$doubled::class, $doubled->value]);
        $this->assertSame([Hectare::class, 0.75], [$quartered::class, $quartered->value]);
    }

    // A square kilometer is 100 hectares, so it holds 50 hectares twice.
    public function test_divides_by_another_value_into_a_plain_ratio(): void
    {
        $this->assertSame(2.0, Area::fromSquareKilometers(1)->divide(Area::fromHectares(50)));
    }

    #[DataProvider('divisionsByZero')]
    public function test_refuses_to_divide_by_zero(Closure $division): void
    {
        $this->expectException(DivisionByZeroError::class);

        $division();
    }

    public function test_sums_and_averages_values_in_the_first_ones_unit(): void
    {
        $values = [Area::fromHectares(1), Area::fromSquareMeters(5000), Area::fromHectares(1.5)];

        $sum = Area::sum(...$values);
        $average = Area::average(...$values);

        $this->assertSame([Hectare::class, 3.0], [$sum::class, $sum->value]);
        $this->assertSame([Hectare::class, 1.0], [$average::class, $average->value]);
        $this->assertSame(1.0, Area::average(Area::fromHectares(1))->value);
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

    /**
     * One interface catches everything the package throws of its own, and each also extends the
     * standard exception for its kind of failure.
     *
     * @param  class-string<Throwable>  $parent
     */
    #[DataProvider('packageFailures')]
    public function test_throws_exceptions_an_app_can_catch_together_or_by_kind(Closure $call, string $parent): void
    {
        try {
            $call();
            $this->fail('The call should have thrown.');
        } catch (UnitConversionException $exception) {
            $this->assertInstanceOf($parent, $exception);
        }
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
