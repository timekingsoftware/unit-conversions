<?php

declare(strict_types=1);

use Illuminate\Support\Number;
use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Area\Hectare;
use TimeKing\UnitConversions\Area\SquareKilometer;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Length\Meter;
use TimeKing\UnitConversions\Volume;
use TimeKing\UnitConversions\Volume\GallonUs;

/*
 * The behavior every unit inherits from `Unit` — creation, conversion, magic methods,
 * arithmetic, rounding, formatting, and the exception paths — tested once for the whole
 * package rather than in each family.
 *
 * `Area` is the vehicle, not the subject: nothing here depends on it beyond needing some
 * concrete family with a base unit and a second unit to convert to. The per-family
 * contract lives in `familyContract()`, and `Area` is exercised through it in `AreaTest`
 * like any other family.
 */

it('creates a unit from a shorthand identifier', function () {
    $area = Area::from(5, 'ha');

    expect($area::class)->toBe(Hectare::class);
    expect($area->value)->toBe(5.0);
});

it('creates a unit through the magic from method', function () {
    $area = Area::fromSquareKilometers(2);

    expect($area::class)->toBe(SquareKilometer::class);
    expect($area->value)->toBe(2.0);
});

it('normalizes whitespace and case in an identifier', function () {
    // Identifiers exist to take whatever a user typed or pasted: case is ignored, surrounding
    // whitespace goes — a non-breaking space out of a document included — and interior runs
    // collapse to the single space the multi-word identifiers are registered with.
    expect(Area::from(1, "\u{00A0} HA \t")::class)->toBe(Hectare::class);

    // Volume, because no Area identifier has an interior space to collapse.
    expect(Volume::from(1, 'US  gal')::class)->toBe(GallonUs::class);
});

it('converts into the unit when created on a concrete class', function () {
    // On a family the value is taken as-is; on a concrete unit it is converted into it.
    expect(Area::from(2E6, 'm2')->value)->toBe(2E6);
    expect(SquareKilometer::from(2E6, 'm2')->value)->toBe(2.0);
});

// -----------------

// The family contract only converts through the base unit; this is the one hop between
// two non-base units.
it('converts between two non-base units', function () {
    $hectares = Area::fromSquareKilometers(1)->toHectares();

    expect($hectares::class)->toBe(Hectare::class);
    expect($hectares->value)->toBe(100.0);
});

it('round trips a value back to its original unit')
    ->expect(fn () => Area::fromHectares(3.5)->toSquareKilometers()->toHectares()->value)
    ->toBe(3.5);

it('leaves the base unit unchanged when converting to itself')
    ->expect(fn () => Area::fromSquareMeters(250)->toSquareMeters()->value)
    ->toBe(250.0);

// -----------------

it('formats the value with its symbol')
    ->expect(fn () => Area::fromSquareMeters(1234.5)->format(locale: 'en'))
    ->toBe('1,234.50 m2');

it('formats the value without its symbol')
    ->expect(fn () => Area::fromHectares(10)->format(symbol: false, precision: 0, locale: 'en'))
    ->toBe('10');

// French groups digits with a narrow no-break space, which appending the symbol must leave alone.
it('keeps the spacing the locale groups digits with', function () {
    $number = Area::fromSquareMeters(1234.5)->format(symbol: false, locale: 'fr');

    expect(Area::fromSquareMeters(1234.5)->format(locale: 'fr'))->toBe($number.' m2');
});

it('follows the locale laravel is set to')
    ->expect(fn () => Number::withLocale('nl', fn () => Area::fromSquareMeters(1234.5)->format()))
    ->toBe('1.234,50 m2');

it('casts to a string using the raw value')
    ->expect(fn () => (string) Area::fromHectares(7.25))
    ->toBe('7.25');

// -----------------

it('adds a bare number and another unit', function () {
    // A bare number is taken to be in this unit.
    expect(Area::fromHectares(1)->add(0.5)->value)->toBe(1.5);

    // A unit of the same family is converted into this unit first.
    $sum = Area::fromHectares(1)->add(Area::fromSquareMeters(5000));

    expect($sum::class)->toBe(Hectare::class);
    expect($sum->value)->toBe(1.5);
});

it('subtracts a bare number and another unit', function () {
    expect(Area::fromHectares(1)->subtract(0.5)->value)->toBe(0.5);

    $difference = Area::fromHectares(1)->subtract(Area::fromSquareMeters(5000));

    expect($difference::class)->toBe(Hectare::class);
    expect($difference->value)->toBe(0.5);
});

it('rounds to the units own precision by default', function () {
    $area = Area::fromSquareMeters(1234.5678);

    expect($area->round()->value)->toBe(1234.57);
    expect($area->round(0)->value)->toBe(1235.0);
});

// -----------------

it('rejects a name that resolves to no unit', function (Closure $call) {
    expect($call)->toThrow(InvalidUnitException::class);
})->with([
    'unknown identifier' => [fn () => Area::from(1, 'parsec')],
    'unknown conversion target' => [fn () => Area::fromSquareMeters(1)->to('parsec')],
    'a class that is not a unit' => [fn () => Area::from(1, stdClass::class)],
    // A family is abstract, so naming one where a unit belongs is a mistake like any
    // other unresolvable name rather than a failed instantiation.
    'a family instead of a unit' => [fn () => Area::from(1, Area::class)],
    'a family as conversion target' => [fn () => Area::fromSquareMeters(1)->to(Area::class)],
]);

it('rejects a unit from another family', function (Closure $call) {
    expect($call)->toThrow(IncompatibleUnitException::class);
})->with([
    'instantiating' => [fn () => Area::from(1, Meter::class)],
    'converting to' => [fn () => Area::fromSquareMeters(1)->to(Meter::class)],
    'adding' => [fn () => Area::fromHectares(1)->add(new Meter(5))],
]);

// The method name is resolved at runtime, which is the whole point: the magic methods have
// to reject anything they cannot map to a unit, not just names that look unrelated.
it('rejects a magic method that maps to no unit', function (string $method) {
    expect(fn () => Area::fromHectares(1)->{$method}())->toThrow(BadMethodCallException::class);
    expect(fn () => Area::{$method}(1))->toThrow(BadMethodCallException::class);
})->with([
    'unrelated name' => ['wibble'],
    'unknown target unit' => ['toParsecs'],
    'unknown source unit' => ['fromParsecs'],
]);

/*
 * The magic from methods take their value straight from `__callStatic`'s untyped parameter
 * list, so the number check the signature would normally do is done by hand. `__callStatic`
 * is called directly here because the `@method` docblocks are typed, so a non-numeric call
 * through `Area::fromHectares()` would not get past PHPStan. Each dataset row is the
 * parameter list itself.
 */
it('rejects a magic from method without a numeric value', function (mixed ...$parameters) {
    expect(fn () => Area::__callStatic('fromHectares', array_values($parameters)))->toThrow(TypeError::class);
})->with([
    'no value' => [],
    'numeric string' => ['5'],
    'null' => [null],
    'unit object' => [Area::fromHectares(1)],
]);
