<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Temperature;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Temperature;

final class Kelvin extends Temperature
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'kelvin';

    protected string $symbol = 'K';
}
