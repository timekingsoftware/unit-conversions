<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\Attributes\Test;
use TimeKing\UnitConversions\Temperature;
use TimeKing\UnitConversions\Temperature\Celsius;
use TimeKing\UnitConversions\Temperature\Fahrenheit;
use TimeKing\UnitConversions\Temperature\Kelvin;

class TemperatureTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Temperature::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'K';
    }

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

    #[Test]
    public function it_converts_between_the_two_non_base_scales(): void
    {
        $this->assertUnitValue(212.0, Temperature::from(100, '°C')->to('°F')->value);
        $this->assertUnitValue(-40.0, Temperature::from(-40, '°F')->to('°C')->value);
    }

    #[Test]
    public function it_adds_and_subtracts_another_scale_as_a_difference(): void
    {
        // 9 °F is a 5 °C rise, not the reading -12.78 °C.
        $sum = Temperature::from(20, '°C')->add(new Fahrenheit(9));

        $this->assertInstanceOf(Celsius::class, $sum);
        $this->assertUnitValue(25.0, $sum->value);

        $this->assertUnitValue(15.0, Temperature::from(20, '°C')->subtract(new Fahrenheit(9))->value);

        // A degree Celsius and a kelvin are the same size, so only the offset differs.
        $this->assertUnitValue(25.0, Temperature::from(20, '°C')->add(new Kelvin(5))->value);
        $this->assertUnitValue(283.15, Temperature::from(5, '°C')->toKelvin()->add(new Celsius(5))->value);

        // A bare number is still taken to be in this unit.
        $this->assertUnitValue(25.0, Temperature::from(20, '°C')->add(5)->value);
    }

    #[Test]
    public function it_formats_temperatures_with_a_single_decimal_by_default(): void
    {
        // Temperature overrides the default precision of two decimals.
        $this->assertSame('21.5 °C', Temperature::from(21.5, '°C')->format(locale: 'en'));
    }
}
