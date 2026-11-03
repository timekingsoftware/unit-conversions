<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class Hectoliter extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'hectoliter';

    protected float|int $factor = 0.1;

    protected string $symbol = 'hl';
}
