<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Mass;

final class Gram extends Mass
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'gram';

    protected string $symbol = 'g';
}
