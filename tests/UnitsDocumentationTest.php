<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use PHPUnit\Framework\TestCase;
use ReflectionProperty;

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

        $this->assertEquals($registered, self::documented(), 'docs/units.md is out of step with src/.');
    }

    // -----------------

    /**
     * A family's base unit, and each unit's magic methods, identifiers and symbol, read from the
     * family's source because a `match` cannot be enumerated at runtime.
     *
     * @return array{base: string, units: array<string, array<string, mixed>>}
     */
    private static function registered(string $name): array
    {
        $source = (string) file_get_contents(__DIR__.'/../src/'.$name.'.php');
        $methods = [];
        $units = [];

        preg_match('/\$baseUnit = (\w+)::class;/', $source, $base);
        preg_match_all('/@method static (\w+) (from\w+)\(/', $source, $docblock, PREG_SET_ORDER);
        preg_match_all('/^\s*(.+) => (\w+)::class,$/m', $source, $arms, PREG_SET_ORDER);

        foreach ($docblock as [, $unit, $method]) {
            $methods[$unit][] = $method.'()';
        }

        foreach ($arms as [, $literals, $unit]) {
            preg_match_all('/([\'"])(.*?)\1/', $literals, $identifiers, PREG_SET_ORDER);
            $class = 'TimeKing\\UnitConversions\\'.$name.'\\'.$unit;

            $units[$unit] = [
                'methods' => $methods[$unit] ?? [],
                // `\u{…}` is the only escape the identifiers use.
                'identifiers' => array_map(
                    static fn (array $literal): string => $literal[1] === '"' ? html_entity_decode((string) preg_replace('/\\\\u\{(\w+)\}/', '&#x$1;', $literal[2])) : $literal[2],
                    $identifiers,
                ),
                'symbol' => class_exists($class) ? new ReflectionProperty($class, 'symbol')->getDefaultValue() : null,
            ];
        }

        return ['base' => $base[1] ?? '', 'units' => $units];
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
