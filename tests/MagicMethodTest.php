<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use TimeKing\UnitConversions\Unit;

/*
 * The `@method` docblock on a family is the only thing making its magic `fromX()`/`toX()`
 * methods visible to the IDE and PHPStan, and nothing at runtime ties it to
 * `classFromIdentifier()`. These tests keep the two in step.
 */

/**
 * Every family, discovered from the filesystem so a new one is covered without being registered here.
 *
 * A family is exactly the class that owns a directory of units, so discovery goes by directory
 * rather than by `src/*.php`. That also keeps a made-up class name away from the autoloader: a
 * name built from the file name of anything in `src/` that is not a class — a helper file loaded
 * through Composer's `files`, say — resolves through PSR-4 and loads that file a second time.
 * `Concerns` and `Exceptions` have no matching class, so they fall out on the `is_a()` check.
 *
 * @return array<int, class-string<Unit>>
 */
function families(): array
{
    $families = [];

    foreach (glob(__DIR__.'/../src/*', GLOB_ONLYDIR) ?: [] as $directory) {
        $class = 'TimeKing\\UnitConversions\\'.basename($directory);

        if ($class !== Unit::class && is_a($class, Unit::class, true)) {
            $families[] = $class;
        }
    }

    return $families;
}

/**
 * Every unit class in a family's directory, discovered from the filesystem so a new one is
 * held to the same rules without being registered here.
 *
 * @param  class-string<Unit>  $family
 * @return array<int, class-string<Unit>>
 */
function unitsOf(string $family): array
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
function documentedMethods(string $family): array
{
    $docblock = new ReflectionClass($family)->getDocComment();

    if ($docblock === false) {
        throw new UnexpectedValueException("$family has no docblock declaring its magic methods.");
    }

    preg_match_all('/@method\s+(static\s+)?(\S+)\s+(from|to)(\w+)\(/', $docblock, $matches, PREG_SET_ORDER);

    return array_map(static fn (array $match): array => [$match[1], $match[2], $match[3], $match[4]], $matches);
}

// -----------------

it('documents a resolvable magic method for every entry', function () {
    foreach (families() as $family) {
        foreach (documentedMethods($family) as [$static, $returns, $prefix, $name]) {
            $method = $prefix.$name;
            $identifier = Str::snake($name);
            $class = $family::classFromIdentifier($identifier) ?? '';

            expect($class)->not->toBeEmpty("$family::$method() snake-cases to '$identifier', which no identifier matches.");
            expect(class_basename($class))->toBe($returns, "$family::$method() is documented as returning $returns.");
            expect($static !== '')->toBe($prefix === 'from', "$family::$method() has the wrong static-ness documented.");
        }
    }
});

it('documents both magic methods for every unit', function () {
    foreach (families() as $family) {
        $documented = ['from' => [], 'to' => []];

        foreach (documentedMethods($family) as [, , $prefix, $name]) {
            $documented[$prefix][] = $family::classFromIdentifier(Str::snake($name));
        }

        foreach (unitsOf($family) as $unit) {
            expect(in_array($unit, $documented['from'], true))->toBeTrue("$unit has no @method from entry on $family.");
            expect(in_array($unit, $documented['to'], true))->toBeTrue("$unit has no @method to entry on $family.");
        }
    }
});

/*
 * `Unit::familyOf()` resolves a family by walking `get_parent_class()` up to the direct child
 * of `Unit`, so the hierarchy has to be exactly three levels deep: an abstract family under
 * `Unit`, and final units directly under that. An intermediate abstract class silently becomes
 * "the family", which breaks compatibility checks and `to()`.
 */
it('keeps the hierarchy three levels deep', function () {
    foreach (families() as $family) {
        expect(get_parent_class($family))->toBe(Unit::class, "$family must extend Unit directly.");
        expect(new ReflectionClass($family)->isAbstract())->toBeTrue("$family must be abstract.");

        foreach (unitsOf($family) as $unit) {
            expect(get_parent_class($unit))->toBe($family, "$unit must extend $family directly.");
            expect(new ReflectionClass($unit)->isFinal())->toBeTrue("$unit must be final.");
        }
    }
});
