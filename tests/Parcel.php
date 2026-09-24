<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use Illuminate\Database\Eloquent\Model;
use TimeKing\UnitConversions\Casts\AsUnit;
use TimeKing\UnitConversions\Mass\Kilogram;
use TimeKing\UnitConversions\Unit;

/**
 * A model with a weight cast to kilograms, for `AsUnitTest`. It is never saved, so it needs no table.
 *
 * @property-read Kilogram|null $weight
 * @property-write Unit|float|int|string|null $weight
 */
final class Parcel extends Model
{
    protected function casts(): array
    {
        return ['weight' => AsUnit::of(Kilogram::class)];
    }
}
