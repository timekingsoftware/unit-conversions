<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use TimeKing\UnitConversions\Energy;
use TimeKing\UnitConversions\Energy\BritishThermalUnit;
use TimeKing\UnitConversions\Energy\Calorie;
use TimeKing\UnitConversions\Energy\Joule;
use TimeKing\UnitConversions\Energy\Kilocalorie;
use TimeKing\UnitConversions\Energy\Kilojoule;
use TimeKing\UnitConversions\Energy\KilowattHour;
use TimeKing\UnitConversions\Energy\Megajoule;
use TimeKing\UnitConversions\Energy\MegawattHour;
use TimeKing\UnitConversions\Energy\WattHour;

class EnergyTest extends ConversionTestCase
{
    protected static function family(): string
    {
        return Energy::class;
    }

    protected static function baseIdentifier(): string
    {
        return 'j';
    }

    // -----------------

    public static function identifiers(): array
    {
        return [
            'megajoule symbol' => ['MJ', Megajoule::class],
            'megajoule plural' => ['megajoules', Megajoule::class],
            'kilojoule symbol' => ['kJ', Kilojoule::class],
            'kilojoule plural' => ['kilojoules', Kilojoule::class],
            'joule symbol' => ['J', Joule::class],
            'joule plural' => ['joules', Joule::class],
            'megawatt hour symbol' => ['MWh', MegawattHour::class],
            'megawatt hour snake' => ['megawatt_hours', MegawattHour::class],
            'kilowatt hour symbol' => ['kWh', KilowattHour::class],
            'kilowatt hour snake' => ['kilowatt_hours', KilowattHour::class],
            'watt hour symbol' => ['Wh', WattHour::class],
            'watt hour snake' => ['watt_hours', WattHour::class],
            'kilocalorie symbol' => ['kcal', Kilocalorie::class],
            'kilocalorie plural' => ['kilocalories', Kilocalorie::class],
            'calorie symbol' => ['cal', Calorie::class],
            'calorie plural' => ['calories', Calorie::class],
            'british thermal unit symbol' => ['BTU', BritishThermalUnit::class],
            'british thermal unit snake' => ['british_thermal_units', BritishThermalUnit::class],
        ];
    }

    public static function conversions(): array
    {
        return [
            'megajoule' => ['MJ', Megajoule::class, 1, 1E6],
            'kilojoule' => ['kJ', Kilojoule::class, 1, 1000.0],
            'joule' => ['J', Joule::class, 1, 1.0],
            // A watt sustained for an hour is 3600 J.
            'megawatt hour' => ['MWh', MegawattHour::class, 1, 1E6 * 3600],
            'kilowatt hour' => ['kWh', KilowattHour::class, 1, 1000 * 3600],
            'watt hour' => ['Wh', WattHour::class, 1, 3600.0],
            // The thermochemical calorie is exactly 4.184 J.
            'kilocalorie' => ['kcal', Kilocalorie::class, 1, 4184.0],
            'calorie' => ['cal', Calorie::class, 1, 4.184],
            // The international table BTU is exactly 1055.05585262 J.
            'british thermal unit' => ['BTU', BritishThermalUnit::class, 1, 1055.05585262],
        ];
    }
}
