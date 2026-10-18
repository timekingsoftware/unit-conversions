<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
use TimeKing\UnitConversions\Casts\AsUnit;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TimeKing\UnitConversions\Length;
use TimeKing\UnitConversions\Mass;
use TimeKing\UnitConversions\Mass\Kilogram;
use TypeError;

/**
 * The cast is exercised through a real Eloquent model, which needs no database for anything
 * short of saving it: assigning, reading and serializing all happen on the model itself.
 */
final class AsUnitTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function classesThatAreNotUnits(): array
    {
        return [
            'a family' => [Mass::class],
            'a class that is not a unit' => [stdClass::class],
        ];
    }

    // -----------------

    public function test_declares_the_cast_the_way_laravel_passes_it_a_parameter(): void
    {
        $this->assertSame(AsUnit::class.':'.Kilogram::class, AsUnit::of(Kilogram::class));
    }

    public function test_stores_a_unit_converted_into_the_columns_unit(): void
    {
        $parcel = $this->parcel();
        $parcel->weight = Mass::fromPounds(10);

        // An avoirdupois pound is exactly 0.45359237 kg.
        $this->assertEqualsWithDelta(10 * 0.45359237, $parcel->getAttributes()['weight'], 1E-12);
    }

    // Eloquent would otherwise keep the pounds that were assigned and hand them back.
    public function test_reads_an_assigned_unit_back_in_the_columns_unit(): void
    {
        $parcel = $this->parcel();
        $parcel->weight = Mass::fromPounds(10);

        $this->assertEquals(Mass::fromPounds(10)->toKilograms(), $parcel->weight);
    }

    // A DECIMAL column comes back from the database as a string.
    public function test_reads_the_column_as_its_unit(): void
    {
        $parcel = $this->parcel();
        $parcel->setRawAttributes(['weight' => '22.68000']);

        $this->assertEquals(new Kilogram(22.68), $parcel->weight);
    }

    public function test_stores_a_bare_number_as_already_in_the_columns_unit(): void
    {
        $parcel = $this->parcel();

        $parcel->weight = 20;
        $this->assertSame(20.0, $parcel->getAttributes()['weight']);

        // As a form would submit it.
        $parcel->weight = '20.5';
        $this->assertSame(20.5, $parcel->getAttributes()['weight']);
    }

    public function test_keeps_null_as_null_both_ways(): void
    {
        $parcel = $this->parcel();
        $parcel->weight = null;

        $this->assertNull($parcel->getAttributes()['weight']);
        $this->assertNull($parcel->weight);
    }

    public function test_outputs_the_attribute_as_its_value_and_symbol(): void
    {
        $parcel = $this->parcel();
        $parcel->weight = Mass::fromKilograms(2.5);

        $this->assertSame(['weight' => ['value' => 2.5, 'unit' => 'kg']], $parcel->toArray());
        $this->assertSame('{"weight":{"value":2.5,"unit":"kg"}}', $parcel->toJson());
    }

    public function test_rejects_a_unit_from_another_family(): void
    {
        $this->expectException(IncompatibleUnitException::class);

        $this->parcel()->weight = Length::fromMeters(1);
    }

    public function test_rejects_a_value_that_is_not_a_number(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessageIsOrContains('Cannot store string in a '.Kilogram::class.' column');

        $this->parcel()->weight = 'heavy';
    }

    #[DataProvider('classesThatAreNotUnits')]
    public function test_refuses_to_cast_to_anything_but_a_unit(string $class): void
    {
        $this->expectException(InvalidUnitException::class);

        new AsUnit($class);
    }

    // -----------------

    private function parcel(): Parcel
    {
        return new Parcel;
    }
}
