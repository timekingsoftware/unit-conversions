<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Inch extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'inch';

    protected float|int $factor = 0.0254;

    protected string $symbol = 'in';
}
