<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * The onshore renminbi (CNY), not the offshore CNH it trades apart from.
 */
final class ChineseYuan extends Currency
{
    protected string $symbol = 'CNY';
}
