<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

/**
 * Exactly 25.4 conventional millimeters of mercury, as used in aviation and US weather reports.
 */
final class InchOfMercury extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'inch-ofhg';

    protected float|int $factor = 3386.388640341;

    protected string $symbol = 'inHg';
}
