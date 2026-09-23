<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * Only days from 2005-07-01, when the new leu replaced the old one, are quoted in new lei.
 */
final class RomanianLeu extends Currency
{
    protected string $symbol = 'RON';
}
