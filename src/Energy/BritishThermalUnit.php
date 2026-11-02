<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

/**
 * The international table BTU of exactly 1055.05585262 J.
 */
final class BritishThermalUnit extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'british-thermal-unit';

    protected float|int $factor = 1055.05585262;

    protected string $symbol = 'BTU';
}
