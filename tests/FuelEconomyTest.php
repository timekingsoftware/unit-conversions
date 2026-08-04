<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\Attributes\Test;
use TimeKing\UnitConversions\FuelEconomy;
use TimeKing\UnitConversions\FuelEconomy\KilometerPerLiter;
use TimeKing\UnitConversions\FuelEconomy\LiterPerHundredKilometers;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallon;
use TimeKing\UnitConversions\FuelEconomy\MilesPerGallonImperial;

class FuelEconomyTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return FuelEconomy::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'km/l';
    }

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
            'miles per gallon imperial symbol' => ['mpg imperial', MilesPerGallonImperial::class],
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

    #[Test]
    public function it_round_trips_an_inverse_unit_through_the_base_unit(): void
    {
        $consumption = FuelEconomy::from(6.25, 'l/100km')
            ->to('km/l')
            ->to('l/100km');

        $this->assertUnitValue(6.25, $consumption->value);
    }
}
