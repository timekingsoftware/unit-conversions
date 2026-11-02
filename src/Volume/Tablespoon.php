<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US customary tablespoon of half a US fluid ounce. Not the 15 ml metric tablespoon.
 */
final class Tablespoon extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'tablespoon';

    protected float|int $factor = 1.478676478125E-5;

    protected string $symbol = 'tbsp';
}
