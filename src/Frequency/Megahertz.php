<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Frequency;

final class Megahertz extends Frequency
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'megahertz';

    protected float|int $factor = 1E6;

    protected string $symbol = 'MHz';
}
