<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The oil barrel of 42 US liquid gallons, not any of the beer or dry barrels.
 */
final class Barrel extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'barrel';

    protected float|int $factor = 0.158987294928;

    protected string $symbol = 'bbl';
}
