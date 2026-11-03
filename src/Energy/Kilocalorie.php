<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

/**
 * A thousand thermochemical calories: the kcal on food labels.
 */
final class Kilocalorie extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilocalorie';

    protected float|int $factor = 4184;

    protected string $symbol = 'kcal';
}
