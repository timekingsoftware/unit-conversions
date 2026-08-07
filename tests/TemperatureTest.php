<?php

declare(strict_types=1);

use TimeKing\UnitConversions\Temperature;
use TimeKing\UnitConversions\Temperature\Celsius;
use TimeKing\UnitConversions\Temperature\Fahrenheit;
use TimeKing\UnitConversions\Temperature\Kelvin;

familyContract(
    family: Temperature::class,
    baseUnit: 'K',
    identifiers: [
        'kelvin symbol' => ['K', Kelvin::class],
        'kelvin name' => ['Kelvin', Kelvin::class],
        'kelvin lowercase name' => ['kelvin', Kelvin::class],
        'fahrenheit symbol' => ['°F', Fahrenheit::class],
        'fahrenheit shorthand' => ['F', Fahrenheit::class],
        'fahrenheit name' => ['fahrenheit', Fahrenheit::class],
        'celsius symbol' => ['°C', Celsius::class],
        'celsius shorthand' => ['C', Celsius::class],
        'celsius name' => ['celsius', Celsius::class],
    ],
    conversions: [
        'kelvin' => ['K', Kelvin::class, 273.15, 273.15],
        'celsius freezing point' => ['°C', Celsius::class, 0, 273.15],
        'celsius room temperature' => ['°C', Celsius::class, 25, 298.15],
        'fahrenheit freezing point' => ['°F', Fahrenheit::class, 32, 273.15],
        'fahrenheit room temperature' => ['°F', Fahrenheit::class, 77, 298.15],
    ],
);

it('converts between the two non-base scales', function () {
    expectUnitValue(Temperature::from(100, '°C')->to('°F')->value, 212.0);
    expectUnitValue(Temperature::from(-40, '°F')->to('°C')->value, -40.0);
});

it('treats another scale as a difference rather than a reading', function () {
    // 9 °F is a 5 °C rise, not the reading -12.78 °C.
    $sum = Temperature::from(20, '°C')->add(new Fahrenheit(9));

    expect($sum::class)->toBe(Celsius::class);
    expectUnitValue($sum->value, 25.0);
    expectUnitValue(Temperature::from(20, '°C')->subtract(new Fahrenheit(9))->value, 15.0);

    // A degree Celsius and a kelvin are the same size, so only the offset differs.
    expectUnitValue(Temperature::from(20, '°C')->add(new Kelvin(5))->value, 25.0);
    expectUnitValue(Temperature::from(5, '°C')->toKelvin()->add(new Celsius(5))->value, 283.15);

    // A bare number is still taken to be in this unit.
    expectUnitValue(Temperature::from(20, '°C')->add(5)->value, 25.0);
});

// Temperature overrides the default precision of two decimals.
it('formats temperatures with a single decimal by default')
    ->expect(fn () => Temperature::from(21.5, '°C')->format(locale: 'en'))
    ->toBe('21.5 °C');
