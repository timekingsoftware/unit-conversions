<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Frequency;

final class Kilohertz extends Frequency
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilohertz';

    protected float|int $factor = 1E3;

    protected string $symbol = 'kHz';
}
