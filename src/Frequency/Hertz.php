<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Frequency;

final class Hertz extends Frequency
{
    use BaseUnit;

    protected string $symbol = 'Hz';
}
