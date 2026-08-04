<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\FuelEconomy;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\FuelEconomy;

final class KilometerPerLiter extends FuelEconomy
{
    use BaseUnit;

    protected string $symbol = 'km/l';
}
