<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicYard extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cubic-yard';

    protected float|int $factor = 0.764554857984;

    protected string $symbol = 'yd3';
}
