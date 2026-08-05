<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Tests;

use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use TimeKing\UnitConversions\Unit;

/**
 * The `@method` docblock on a family is the only thing making its magic `fromX()`/`toX()`
 * methods visible to the IDE and PHPStan, and nothing at runtime ties it to
 * `classFromIdentifier()`. These tests keep the two in step.
 */
class MagicMethodTest extends TestCase
{
    /**
     * Every family, discovered from the filesystem so a new one is covered without being registered here.
     *
     * @return array<string, array{class-string<Unit>}>
     */
    public static function families(): array
    {
        $families = [];

        foreach (glob(__DIR__.'/../src/*.php') ?: [] as $file) {
            $name = basename($file, '.php');
            $class = 'TimeKing\\UnitConversions\\'.$name;

            if ($class !== Unit::class && is_a($class, Unit::class, true)) {
                $families[$name] = [$class];
            }
        }

        return $families;
    }

    // -----------------

    /**
     * @param  class-string<Unit>  $family
     */
    #[Test]
    #[DataProvider('families')]
    public function it_documents_a_resolvable_magic_method_for_every_entry(string $family): void
    {
        foreach (static::documentedMethods($family) as [$static, $returns, $prefix, $name]) {
            $method = $prefix.$name;
            $identifier = Str::snake($name);
            $class = $family::classFromIdentifier($identifier);

            $this->assertNotNull($class, "$family::$method() snake-cases to '$identifier', which no identifier matches.");
            $this->assertSame(class_basename($class), $returns, "$family::$method() is documented as returning $returns.");
            $this->assertSame($prefix === 'from', $static !== '', "$family::$method() has the wrong static-ness documented.");
        }
    }

    /**
     * @param  class-string<Unit>  $family
     */
    #[Test]
    #[DataProvider('families')]
    public function it_documents_both_magic_methods_for_every_unit(string $family): void
    {
        $documented = ['from' => [], 'to' => []];

        foreach (static::documentedMethods($family) as [, , $prefix, $name]) {
            $documented[$prefix][] = $family::classFromIdentifier(Str::snake($name));
        }

        foreach (glob(__DIR__.'/../src/'.class_basename($family).'/*.php') ?: [] as $file) {
            $unit = $family.'\\'.basename($file, '.php');

            $this->assertContains($unit, $documented['from'], "$unit has no @method from entry on $family.");
            $this->assertContains($unit, $documented['to'], "$unit has no @method to entry on $family.");
        }
    }

    // -----------------

    /**
     * The `fromX()`/`toX()` entries of a family's docblock, as [static, return type, prefix, name].
     *
     * @param  class-string<Unit>  $family
     * @return array<int, array{string, string, string, string}>
     */
    protected static function documentedMethods(string $family): array
    {
        $docblock = new ReflectionClass($family)->getDocComment();

        self::assertIsString($docblock, "$family has no docblock declaring its magic methods.");

        preg_match_all('/@method\s+(static\s+)?(\S+)\s+(from|to)(\w+)\(/', $docblock, $matches, PREG_SET_ORDER);

        return array_map(static fn (array $match): array => [$match[1], $match[2], $match[3], $match[4]], $matches);
    }
}
