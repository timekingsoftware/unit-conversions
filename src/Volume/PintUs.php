<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US liquid pint, an eighth of a US liquid gallon.
 */
final class PintUs extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'pint';

    protected float|int $factor = 4.73176473E-4;

    protected string $symbol = 'US pt';
}
