<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Frequency;

final class Gigahertz extends Frequency
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'gigahertz';

    protected float|int $factor = 1E9;

    protected string $symbol = 'GHz';
}
