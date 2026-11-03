<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The imperial quart, a quarter of an imperial gallon. Not the US liquid quart.
 */
final class Quart extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'quart-imperial';

    protected float|int $factor = 1.1365225E-3;

    protected string $symbol = 'qt';
}
