<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\FuelEconomy;
use TimeKing\UnitConversions\FuelEconomy\KilometerPerLiter;
use TimeKing\UnitConversions\FuelEconomy\LiterPerHundredKilometers;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallon;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallonImperial;

final class FuelEconomyTest extends FamilyTestCase
{
    protected string $family = FuelEconomy::class;

    protected string $baseUnit = 'km/l';

    // -----------------

    public static function identifiers(): array
    {
        return [
            'kilometer per liter symbol' => ['km/l', KilometerPerLiter::class],
            'kilometer per liter snake' => ['kilometers_per_liter', KilometerPerLiter::class],
            'liter per hundred kilometers symbol' => ['l/100km', LiterPerHundredKilometers::class],
            'liter per hundred kilometers snake' => ['liters_per_hundred_kilometers', LiterPerHundredKilometers::class],
            'miles per gallon symbol' => ['mpg', MilesPerGallon::class],
            'miles per gallon snake' => ['miles_per_gallon', MilesPerGallon::class],
            'miles per gallon imperial symbol' => ['mpg (imp)', MilesPerGallonImperial::class],
            'miles per gallon imperial name' => ['mpg imperial', MilesPerGallonImperial::class],
            'miles per gallon imperial snake' => ['miles_per_gallon_imperial', MilesPerGallonImperial::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'kilometer per liter' => ['km/l', KilometerPerLiter::class, 1, 1.0],
            // l/100km is inversely proportional: 5 l/100km covers 20 km on a liter.
            'liter per hundred kilometers' => ['l/100km', LiterPerHundredKilometers::class, 5, 20.0],
            // 1 US mpg = 1.609344 km / 3.785411784 l.
            'miles per gallon' => ['mpg', MilesPerGallon::class, 1, 1.609344 / 3.785411784],
            // 1 imperial mpg = 1.609344 km / 4.54609 l.
            'miles per gallon imperial' => ['mpg imperial', MilesPerGallonImperial::class, 1, 1.609344 / 4.54609],
        ];
    }

    // -----------------

    public function test_round_trips_an_inverse_unit_through_the_base_unit(): void
    {
        $this->assertUnitValue(6.25, FuelEconomy::from(6.25, 'l/100km')->to('km/l')->to('l/100km')->value);
    }

    // Consumption runs opposite to economy, and comparing goes by economy: 5 l/100km is 20 km/l.
    public function test_compares_by_economy_so_using_less_fuel_is_greater(): void
    {
        $five = new LiterPerHundredKilometers(5);
        $six = new LiterPerHundredKilometers(6);

        $this->assertTrue($five->isGreaterThan($six));
        $this->assertTrue($six->isLessThan($five));
        $this->assertTrue($five->isGreaterThan(new KilometerPerLiter(19)));
        $this->assertTrue((new KilometerPerLiter(19))->isLessThan($five));
        $this->assertTrue($five->isEqualTo(new KilometerPerLiter(20)));

        $this->assertSame($five, FuelEconomy::max($six, $five));
    }

    public function test_converts_zero_to_infinity_both_ways(): void
    {
        $this->assertSame(INF, (new LiterPerHundredKilometers(0))->toKilometersPerLiter()->value);
        $this->assertSame(INF, (new KilometerPerLiter(0))->toLitersPerHundredKilometers()->value);
    }

    // No fuel at all is infinite economy, whose tolerance would be infinite too.
    public function test_compares_using_no_fuel_as_greater_than_any_economy(): void
    {
        $none = new LiterPerHundredKilometers(0);
        $five = new LiterPerHundredKilometers(5);

        $this->assertFalse($none->isEqualTo($five));
        $this->assertTrue($none->isGreaterThan($five));
        $this->assertTrue($five->isLessThan($none));
        $this->assertTrue($none->isEqualTo(new LiterPerHundredKilometers(0)));

        $this->assertSame($none, FuelEconomy::max($five, $none));
    }

    // Dividing agrees with comparing: 5 l/100km is 20 km/l, twice the economy of 10 l/100km.
    public function test_divides_by_economy_so_using_half_the_fuel_is_twice_as_much(): void
    {
        $five = new LiterPerHundredKilometers(5);

        $this->assertUnitValue(2.0, $five->divide(new LiterPerHundredKilometers(10)));
        $this->assertUnitValue(2.0, $five->divide(new KilometerPerLiter(10)));
    }
}
