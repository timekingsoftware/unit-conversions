<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The imperial pint, an eighth of an imperial gallon. Not the US liquid pint.
 */
final class Pint extends Volume
{
    use SymmetricalUnit;

    protected float|int $factor = 5.6826125E-4;

    protected string $symbol = 'pt';
}
