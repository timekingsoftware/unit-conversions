<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

/**
 * The conventional millimeter of mercury. The torr, a 760th of a standard atmosphere, differs from it by about one part in seven million and resolves to this unit as well.
 */
final class MillimeterOfMercury extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'millimeter-ofhg';

    protected float|int $factor = 133.322387415;

    protected string $symbol = 'mmHg';
}
