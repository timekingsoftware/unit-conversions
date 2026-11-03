<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Mile extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'mile';

    protected float|int $factor = 1609.344;

    protected string $symbol = 'mi';
}
