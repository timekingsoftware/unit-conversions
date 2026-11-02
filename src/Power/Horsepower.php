<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Power;

/**
 * Mechanical horsepower: 550 foot-pounds-force per second, or exactly 745.6998715822702 W.
 */
final class Horsepower extends Power
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'horsepower';

    protected float|int $factor = 745.6998715822702;

    protected string $symbol = 'hp';
}
