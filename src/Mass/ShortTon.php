<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

/**
 * The US short ton of 2000 avoirdupois pounds.
 */
final class ShortTon extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'ton';

    protected float|int $factor = 907184.74;

    protected string $symbol = 'short tn';
}
