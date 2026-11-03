<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Energy;

final class Joule extends Energy
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'joule';

    protected string $symbol = 'J';
}
