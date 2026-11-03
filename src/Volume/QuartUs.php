<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US liquid quart, a quarter of a US liquid gallon.
 */
final class QuartUs extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'quart';

    protected float|int $factor = 9.46352946E-4;

    protected string $symbol = 'US qt';
}
