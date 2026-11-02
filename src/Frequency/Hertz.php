<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Frequency;

final class Hertz extends Frequency
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'hertz';

    protected string $symbol = 'Hz';
}
