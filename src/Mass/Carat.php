<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

/**
 * The metric carat, defined as exactly 200 mg.
 */
final class Carat extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'carat';

    protected float|int $factor = 0.2;

    protected string $symbol = 'ct';
}
