<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

final class MegawattHour extends Energy
{
    use SymmetricalUnit;

    protected float|int $factor = 3.6E9;

    protected string $symbol = 'MWh';
}
