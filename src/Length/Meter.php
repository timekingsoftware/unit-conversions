<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Length;

final class Meter extends Length
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'meter';

    protected string $symbol = 'm';
}
