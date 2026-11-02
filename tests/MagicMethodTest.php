<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use TimeKing\UnitConversions\Mass\LongTon;
use TimeKing\UnitConversions\Power\HorsepowerMetric;
use TimeKing\UnitConversions\Unit;
use TimeKing\UnitConversions\Volume\Pint;
use UnexpectedValueException;

/**
 * The `@method` docblock on a family is the only thing making its magic `fromX()`/`toX()`
 * methods visible to the IDE and PHPStan, and nothing at runtime ties it to
 * `classFromIdentifier()`. These tests keep the two in step.
 */
final class MagicMethodTest extends TestCase
{
    /**
     * The units CLDR has no name for, which `formatLong()` writes with their symbol instead.
     */
    private const array UNNAMED = [LongTon::class, HorsepowerMetric::class, Pint::class];

    /**
     * Every family, discovered from the filesystem so a new one is covered without being registered here.
     *
     * A family is exactly the class that owns a directory of units, so discovery goes by directory
     * rather than by `src/*.php`. That also keeps a made-up class name away from the autoloader: a
     * name built from the file name of anything in `src/` that is not a class — a helper file loaded
     * through Composer's `files`, say — resolves through PSR-4 and loads that file a second time.
     * `Concerns` and `Exceptions` have no matching class, so they fall out on the `is_a()` check.
     *
     * @return array<string, array{class-string<Unit>}>
     */
    public static function families(): array
    {
        $families = [];

        foreach (glob(__DIR__.'/../src/*', GLOB_ONLYDIR) ?: [] as $directory) {
            $class = 'TimeKing\\UnitConversions\\'.basename($directory);

            if ($class !== Unit::class && is_a($class, Unit::class, true)) {
                $families[basename($directory)] = [$class];
            }
        }

        return $families;
    }

    // -----------------

    /**
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_documents_a_resolvable_magic_method_for_every_entry(string $family): void
    {
        foreach (self::documentedMethods($family) as [$static, $returns, $prefix, $name]) {
            $method = $prefix.$name;
            $identifier = Str::snake($name);
            $class = $family::classFromIdentifier($identifier) ?? '';

            $this->assertNotSame('', $class, "$family::$method() snake-cases to '$identifier', which no identifier matches.");
            $this->assertSame($returns, class_basename($class), "$family::$method() is documented as returning $returns.");
            $this->assertSame($prefix === 'from', $static !== '', "$family::$method() has the wrong static-ness documented.");
        }
    }

    /**
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_documents_both_magic_methods_for_every_unit(string $family): void
    {
        $documented = ['from' => [], 'to' => []];

        foreach (self::documentedMethods($family) as [, , $prefix, $name]) {
            $documented[$prefix][] = $family::classFromIdentifier(Str::snake($name));
        }

        foreach (self::unitsOf($family) as $unit) {
            $this->assertContains($unit, $documented['from'], "$unit has no @method from entry on $family.");
            $this->assertContains($unit, $documented['to'], "$unit has no @method to entry on $family.");
        }
    }

    /**
     * A unit's JSON carries its symbol, which `from()` has to read back as that same unit, so two
     * units of a family cannot share a symbol.
     *
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_reads_every_unit_back_from_its_json(string $family): void
    {
        foreach (self::unitsOf($family) as $unit) {
            $json = new $unit(1)->jsonSerialize();

            $this->assertSame($unit, $family::from($json['value'], $json['unit'])::class, "$unit's symbol '{$json['unit']}' reads back as another unit.");
        }
    }

    /**
     * `units()` is what an app builds a list of units from, so it has to hold every unit in the
     * family's directory, keyed by the symbol its JSON carries.
     *
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_lists_every_unit_by_its_symbol(string $family): void
    {
        $expected = [];

        foreach (self::unitsOf($family) as $unit) {
            $expected[new $unit(1)->jsonSerialize()['unit']] = $unit;
        }

        $this->assertEquals($expected, $family::units());
    }

    /**
     * A `CLDR_UNIT` that is misspelled, or missing from a new unit, leaves `formatLong()` writing
     * the symbol as if CLDR had no name for the unit.
     *
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_names_every_unit_cldr_has_a_name_for(string $family): void
    {
        foreach (self::unitsOf($family) as $unit) {
            $long = new $unit(2)->formatLong(locale: 'en');
            $symbol = new $unit(2)->format(locale: 'en');

            if (in_array($unit, self::UNNAMED, true)) {
                $this->assertSame($symbol, $long, "$unit has a name in CLDR after all, so it belongs off the unnamed list.");
            } else {
                $this->assertNotSame($symbol, $long, "$unit has no name intl knows: check its CLDR_UNIT.");
            }
        }
    }

    /**
     * `Unit::familyOf()` resolves a family by walking `get_parent_class()` up to the direct child
     * of `Unit`, so the hierarchy has to be exactly three levels deep: an abstract family under
     * `Unit`, and final units directly under that. An intermediate abstract class silently becomes
     * "the family", which breaks compatibility checks and `to()`.
     *
     * @param  class-string<Unit>  $family
     */
    #[DataProvider('families')]
    public function test_keeps_the_hierarchy_three_levels_deep(string $family): void
    {
        $this->assertSame(Unit::class, get_parent_class($family), "$family must extend Unit directly.");
        $this->assertTrue(new ReflectionClass($family)->isAbstract(), "$family must be abstract.");

        foreach (self::unitsOf($family) as $unit) {
            $this->assertSame($family, get_parent_class($unit), "$unit must extend $family directly.");
            $this->assertTrue(new ReflectionClass($unit)->isFinal(), "$unit must be final.");
        }
    }

    // -----------------

    /**
     * Every unit class in a family's directory, discovered from the filesystem so a new one is
     * held to the same rules without being registered here.
     *
     * @param  class-string<Unit>  $family
     * @return array<int, class-string<Unit>>
     */
    private static function unitsOf(string $family): array
    {
        $units = [];

        foreach (glob(__DIR__.'/../src/'.class_basename($family).'/*.php') ?: [] as $file) {
            $unit = $family.'\\'.basename($file, '.php');

            if (is_a($unit, Unit::class, true) === false) {
                throw new UnexpectedValueException("$unit is not a unit class, so it does not belong in the $family directory.");
            }

            $units[] = $unit;
        }

        return $units;
    }

    /**
     * The `fromX()`/`toX()` entries of a family's docblock, as [static, return type, prefix, name].
     *
     * @param  class-string<Unit>  $family
     * @return array<int, array{string, string, string, string}>
     */
    private static function documentedMethods(string $family): array
    {
        $docblock = new ReflectionClass($family)->getDocComment();

        if ($docblock === false) {
            throw new UnexpectedValueException("$family has no docblock declaring its magic methods.");
        }

        preg_match_all('/@method\s+(static\s+)?(\S+)\s+(from|to)(\w+)\(/', $docblock, $matches, PREG_SET_ORDER);

        return array_map(static fn (array $match): array => [$match[1], $match[2], $match[3], $match[4]], $matches);
    }
}
