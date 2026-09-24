<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Exceptions;

use Throwable;

/**
 * Implemented by every exception the package throws of its own, so one catch covers them all.
 */
interface UnitConversionException extends Throwable
{
    //
}
