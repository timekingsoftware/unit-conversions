<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionClassConstant;
use ReflectionProperty;
use TimeKing\UnitConversions\Unit;

/**
 * `docs/units.md` is written by hand, so this test is what notices when a unit, an identifier, a
 * magic method or a symbol changes in `src/` without it.
 */
final class UnitsDocumentationTest extends TestCase
{
    public function test_lists_every_unit_as_its_family_registers_it(): void
    {
        $registered = [];

        foreach (array_keys(MagicMethodTest::families()) as $name) {
            $registered[$name] = self::registered($name);
        }

        $documented = self::documented();

        $this->assertEquals($registered, $documented, 'docs/units.md is out of step with src/.');

        foreach ($registered as $name => $family) {
            $this->assertSame(array_keys($family['units']), array_keys($documented[$name]['units']), "docs/units.md lists the $name units in another order than units() does.");
        }
    }

    // -----------------

    /**
     * A family's base unit, and each unit's magic methods, identifiers and symbol, in the order
     * `units()` lists them.
     *
     * @return array{base: string, units: array<string, array<string, mixed>>}
     */
    private static function registered(string $name): array
    {
        /** @var class-string<Unit> $family */
        $family = 'TimeKing\\UnitConversions\\'.$name;
        $identifiers = new ReflectionClassConstant($family, 'IDENTIFIERS')->getValue();
        $base = new ReflectionProperty($family, 'baseUnit')->getDefaultValue();
        $methods = [];
        $units = [];

        self::assertIsArray($identifiers);
        self::assertIsString($base);

        preg_match_all('/@method static (\w+) (from\w+)\(/', (string) new ReflectionClass($family)->getDocComment(), $docblock, PREG_SET_ORDER);

        foreach ($docblock as [, $unit, $method]) {
            $methods[$unit][] = $method.'()';
        }

        foreach ($family::units() as $symbol => $class) {
            $unit = class_basename($class);

            $units[$unit] = ['methods' => $methods[$unit] ?? [], 'identifiers' => $identifiers[$class], 'symbol' => $symbol];
        }

        return ['base' => class_basename($base), 'units' => $units];
    }

    /**
     * The same, as `docs/units.md` lists it.
     *
     * @return array<string, array{base: string, units: array<string, array<string, mixed>>}>
     */
    private static function documented(): array
    {
        $markdown = (string) file_get_contents(__DIR__.'/../docs/units.md');
        $families = [];

        preg_match_all('/^## (\w+)$(.*?)(?=^## |\z)/ms', $markdown, $sections, PREG_SET_ORDER);

        foreach ($sections as [, $name, $section]) {
            preg_match('/^Base unit: `(\w+)`/m', $section, $base);
            // A family may add columns of its own after the symbol, as `Currency` does.
            preg_match_all('/^\| `(\w+)` \| ([^|]*) \| ([^|]*) \| `([^`]*)` \|(?: [^|]* \|)*$/m', $section, $rows, PREG_SET_ORDER);

            $units = [];

            foreach ($rows as [, $unit, $methods, $identifiers, $symbol]) {
                $units[$unit] = ['methods' => self::spans($methods), 'identifiers' => self::spans($identifiers), 'symbol' => $symbol];
            }

            $families[$name] = ['base' => $base[1] ?? '', 'units' => $units];
        }

        return $families;
    }

    /**
     * The code spans in a table cell.
     *
     * @return list<string>
     */
    private static function spans(string $cell): array
    {
        preg_match_all('/`([^`]+)`/', $cell, $spans);

        return $spans[1];
    }
}
