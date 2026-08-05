<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

/**
 * The imperial long ton of 2240 avoirdupois pounds.
 */
final class LongTon extends Mass
{
    use SymmetricalUnit;

    protected float|int $factor = 1016046.9088;

    protected string $symbol = 'long tn';
}
