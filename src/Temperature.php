<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use TimeKing\UnitConversions\Temperature\Celsius;
use TimeKing\UnitConversions\Temperature\Fahrenheit;
use TimeKing\UnitConversions\Temperature\Kelvin;

/**
 * @method static Temperature from(float|int $value, string $unit)
 * @method static Temperature parse(string $value, ?string $locale = null)
 * @method static Kelvin fromKelvin(float|int $value)
 * @method static Fahrenheit fromFahrenheit(float|int $value)
 * @method static Celsius fromCelsius(float|int $value)
 * @method Temperature to(string $unit)
 * @method Kelvin toKelvin()
 * @method Fahrenheit toFahrenheit()
 * @method Celsius toCelsius()
 */
abstract class Temperature extends Unit
{
    protected const array IDENTIFIERS = [
        Kelvin::class => ['k', 'kelvin'],
        Fahrenheit::class => ['°f', 'f', 'fahrenheit'],
        Celsius::class => ['°c', 'c', 'celsius'],
    ];

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit = Kelvin::class;

    protected int $precision = 1;

    // -----------------

    /**
     * The scales carry an offset, so a temperature operand is converted as a
     * difference from its own zero point instead of as an absolute reading:
     * 9 °F added to 20 °C is a 5 °C rise, not the reading -12.78 °C.
     *
     * {@inheritDoc}
     */
    protected function amountInThisUnit(Unit|float|int $amount): float
    {
        if ($amount instanceof Unit === false) {
            return (float) $amount;
        }

        return $amount->convertTo(static::class)->value - new ($amount::class)(0)->convertTo(static::class)->value;
    }
}
