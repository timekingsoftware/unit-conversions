<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Temperature;
use TimeKing\UnitConversions\Temperature\Celsius;
use TimeKing\UnitConversions\Temperature\Fahrenheit;
use TimeKing\UnitConversions\Temperature\Kelvin;

final class TemperatureTest extends FamilyTestCase
{
    protected string $family = Temperature::class;

    protected string $baseUnit = 'K';

    // -----------------

    public static function identifiers(): array
    {
        return [
            'kelvin symbol' => ['K', Kelvin::class],
            'kelvin name' => ['Kelvin', Kelvin::class],
            'kelvin lowercase name' => ['kelvin', Kelvin::class],
            'fahrenheit symbol' => ['°F', Fahrenheit::class],
            'fahrenheit shorthand' => ['F', Fahrenheit::class],
            'fahrenheit name' => ['fahrenheit', Fahrenheit::class],
            'celsius symbol' => ['°C', Celsius::class],
            'celsius shorthand' => ['C', Celsius::class],
            'celsius name' => ['celsius', Celsius::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'kelvin' => ['K', Kelvin::class, 273.15, 273.15],
            'celsius freezing point' => ['°C', Celsius::class, 0, 273.15],
            'celsius room temperature' => ['°C', Celsius::class, 25, 298.15],
            'fahrenheit freezing point' => ['°F', Fahrenheit::class, 32, 273.15],
            'fahrenheit room temperature' => ['°F', Fahrenheit::class, 77, 298.15],
        ];
    }

    // -----------------

    public function test_converts_between_the_two_non_base_scales(): void
    {
        $this->assertUnitValue(212.0, Temperature::from(100, '°C')->to('°F')->value);
        $this->assertUnitValue(-40.0, Temperature::from(-40, '°F')->to('°C')->value);
    }

    public function test_treats_another_scale_as_a_difference_rather_than_a_reading(): void
    {
        // 9 °F is a 5 °C rise, not the reading -12.78 °C.
        $sum = Temperature::from(20, '°C')->add(new Fahrenheit(9));

        $this->assertSame(Celsius::class, $sum::class);
        $this->assertUnitValue(25.0, $sum->value);
        $this->assertUnitValue(15.0, Temperature::from(20, '°C')->subtract(new Fahrenheit(9))->value);

        // A degree Celsius and a kelvin are the same size, so only the offset differs.
        $this->assertUnitValue(25.0, Temperature::from(20, '°C')->add(new Kelvin(5))->value);
        $this->assertUnitValue(283.15, Temperature::from(5, '°C')->toKelvin()->add(new Celsius(5))->value);

        // A bare number is still taken to be in this unit.
        $this->assertUnitValue(25.0, Temperature::from(20, '°C')->add(5)->value);
    }

    // Unlike adding, comparing is about readings: taken as a difference, 273.15 K would be 273.15 °C.
    public function test_compares_readings_rather_than_differences(): void
    {
        $this->assertTrue(Temperature::fromCelsius(0)->isEqualTo(Temperature::fromKelvin(273.15)));
        $this->assertTrue(Temperature::fromCelsius(100)->isEqualTo(Temperature::fromFahrenheit(212)));
        $this->assertTrue(Temperature::fromCelsius(0)->isGreaterThan(Temperature::fromFahrenheit(0)));

        // A bare number is a reading on this scale.
        $this->assertTrue(Temperature::fromCelsius(31)->isGreaterThan(30));
    }

    // Only in kelvin does a ratio not depend on the scale: 68 °F and 50 °F are 20 °C and 10 °C.
    public function test_divides_readings_in_kelvin(): void
    {
        $this->assertUnitValue(293.15 / 283.15, Temperature::fromCelsius(20)->divide(Temperature::fromCelsius(10)));
        $this->assertUnitValue(293.15 / 283.15, Temperature::fromFahrenheit(68)->divide(Temperature::fromFahrenheit(50)));
    }

    // 71.6 °F is 22 °C, but as the difference add() would take it, 39.8 °C.
    public function test_sums_and_averages_readings_rather_than_differences(): void
    {
        $readings = [Temperature::fromCelsius(20), Temperature::fromFahrenheit(71.6)];

        $this->assertUnitValue(21.0, Temperature::average(...$readings)->value);
        $this->assertUnitValue(42.0, Temperature::sum(...$readings)->value);
    }

    // Temperature overrides the default precision of two decimals.
    public function test_formats_temperatures_with_a_single_decimal_by_default(): void
    {
        $this->assertSame('21.5 °C', Temperature::from(21.5, '°C')->format(locale: 'en'));
    }
}
