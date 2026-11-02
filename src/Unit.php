<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions;

use BadMethodCallException;
use Illuminate\Support\Number;
use JsonSerializable;
use Locale;
use MessageFormatter;
use NumberFormatter;
use ReflectionClass;
use Stringable;
use TimeKing\UnitConversions\Concerns\Arithmetic;
use TimeKing\UnitConversions\Concerns\Comparisons;
use TimeKing\UnitConversions\Exceptions\IncompatibleUnitException;
use TimeKing\UnitConversions\Exceptions\InvalidUnitException;
use TypeError;

abstract class Unit implements JsonSerializable, Stringable
{
    use Arithmetic;
    use Comparisons;

    /**
     * The family's one identifier registry: each unit with the identifiers it goes by, lowercased,
     * in the order `units()` lists them. `classFromIdentifier()` looks identifiers up in it.
     *
     * @var array<class-string<Unit>, list<string>>
     */
    protected const array IDENTIFIERS = [];

    /**
     * The unit's CLDR identifier, such as `kilometer`, which `formatLong()` has intl name it by.
     * Empty for a unit CLDR has no name for. A constant rather than a property, so a unit costs no
     * more memory for it.
     */
    protected const string CLDR_UNIT = '';

    public readonly float $value;

    /**
     * @var class-string<Unit>
     */
    protected string $baseUnit;

    protected string $symbol = '';

    protected int $precision = 2;

    /**
     * Reused per locale, because constructing a formatter is most of what `format()` costs. A locale
     * can come from a request, so only the 16 most recently created are kept.
     *
     * @var array<string, NumberFormatter>
     */
    private static array $formatters = [];

    /**
     * Reused per locale and pattern for `formatLong()`, and kept to 16 like `$formatters`. Null where
     * intl could not create one, for a unit it has no name for.
     *
     * @var array<string, MessageFormatter|null>
     */
    private static array $messageFormatters = [];

    /**
     * The family of each unit class asked about, so the class hierarchy is walked once per class.
     * Keyed by declared class name, so it holds at most one entry per class.
     *
     * @var array<string, class-string<Unit>>
     */
    private static array $families = [];

    /**
     * The unit each magic method names, keyed by class and method, so a name is snake-cased and
     * looked up once. Method names come from code, so there are only ever a few.
     *
     * @var array<string, class-string<Unit>>
     */
    private static array $magicMethods = [];

    /**
     * Each class's `IDENTIFIERS` turned around, so an identifier is looked up rather than searched
     * for. Keyed by class name, and holding only the registered identifiers, so it stays small.
     *
     * @var array<string, array<string, class-string<Unit>>>
     */
    private static array $identifiers = [];

    // -----------------

    final public function __construct(float|int $value)
    {
        $this->value = (float) $value;
    }

    /**
     * @param  array<int, mixed>  $parameters
     *
     * @throws InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     * @throws TypeError If the value passed to a magic from method is not a number.
     */
    public static function __callStatic(string $name, array $parameters = []): Unit
    {
        $unit = str_starts_with($name, 'from') ? static::unitOfMagicMethod($name, 'from') : null;

        if ($unit !== null) {
            $value = $parameters[0] ?? null;

            if (is_float($value) === false && is_int($value) === false) {
                throw new TypeError(sprintf('Argument #1 ($value) passed to %s::%s() must be of type float|int, %s given.', static::class, $name, get_debug_type($value)));
            }

            return static::fromUnit($value, $unit);
        }

        throw new BadMethodCallException(sprintf('Method %s::%s does not exist.', static::class, $name));
    }

    /**
     * @param  array<int, mixed>  $parameters
     *
     * @throws InvalidUnitException|IncompatibleUnitException
     * @throws BadMethodCallException If the name maps to no unit.
     */
    public function __call(string $name, array $parameters = []): Unit
    {
        $unit = str_starts_with($name, 'to') ? static::unitOfMagicMethod($name, 'to') : null;

        if ($unit !== null) {
            return $this->convertTo($unit);
        }

        throw new BadMethodCallException(sprintf('Method %s::%s does not exist.', static::class, $name));
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }

    /**
     * The value with its unit's symbol, which is also an identifier, so `from()` reads the pair back.
     *
     * @return array{value: float, unit: string}
     */
    public function jsonSerialize(): array
    {
        return ['value' => $this->value, 'unit' => $this->symbol];
    }

    // -----------------

    /**
     * Creates a unit instance from a given value and unit identifier.
     *
     * Called on a family, the given unit is returned as-is: Length::from(1000, 'm') is 1000 meters.
     * Called on a concrete unit, the value is converted into it: Kilometer::from(1000, 'm') is 1 kilometer.
     *
     * @param  float|int  $value  The value associated with the unit.
     * @param  string  $unit  The identifier of the unit, which can be a shorthand or fully qualified name.
     * @return Unit The created unit instance.
     *
     * @throws IncompatibleUnitException If the target unit is incompatible for conversion.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public static function from(float|int $value, string $unit): Unit
    {
        return static::fromUnit($value, static::resolveUnitClass($unit));
    }

    /**
     * Reads a number followed by a unit, such as `'1.5 km'`, `'20°C'` or, in Dutch, `'1.234,5 km'`,
     * so what `format()` writes reads back. Called on a family or on a concrete unit, it returns
     * what `from()` would.
     *
     * @param  string  $value  The number as the locale writes it, then any identifier `from()` takes.
     * @param  string|null  $locale  The locale the number is written for, or null for the default locale.
     *
     * @throws IncompatibleUnitException If the unit belongs to another family.
     * @throws InvalidUnitException If the value is not a number followed by a unit of this family.
     */
    public static function parse(string $value, ?string $locale = null): Unit
    {
        $value = static::squish($value);
        $offset = 0;
        $number = self::formatter($locale)->parse($value, NumberFormatter::TYPE_DOUBLE, $offset);

        if ($number === false || $offset === strlen($value)) {
            throw new InvalidUnitException("Cannot read '$value' as a number followed by a unit.");
        }

        return static::from($number, substr($value, $offset));
    }

    /**
     * `from()` for a unit class that is already resolved.
     *
     * @template T of Unit
     *
     * @param  class-string<T>  $unit
     * @return T|static
     *
     * @throws IncompatibleUnitException If the unit belongs to another family.
     */
    protected static function fromUnit(float|int $value, string $unit): Unit
    {
        $family = static::familyOf(static::class);

        if (static::familyOf($unit) !== $family) {
            throw new IncompatibleUnitException('Cannot instantiate '.$unit.' as a unit object because it does not belong to '.$family.'.');
        }

        $instance = new $unit($value);

        if (static::class === $family || static::class === $unit) {
            return $instance;
        }

        return static::fromBase($instance->toBaseValue($instance->value));
    }

    /**
     * Converts the current unit to the specified unit.
     *
     * @param  string  $unit  The target unit to convert to.
     * @return self An instance of the target unit holding the converted value, or this one when it is already in that unit.
     *
     * @throws IncompatibleUnitException If the source and target units are incompatible for conversion.
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    public function to(string $unit): self
    {
        return $this->convertTo(static::resolveUnitClass($unit));
    }

    /**
     * `to()` for a unit class that is already resolved, as the package's own conversions have it.
     *
     * @param  class-string<Unit>  $unit
     *
     * @throws IncompatibleUnitException If the unit belongs to another family.
     */
    protected function convertTo(string $unit): self
    {
        // Already in that unit, and immutable, so the detour through the base unit would only add
        // float noise, or for a currency a rate to fetch.
        if ($unit === static::class) {
            return $this;
        }

        if (static::familyOf($unit) !== static::familyOf($this::class)) {
            throw new IncompatibleUnitException('Cannot convert from '.$this::class.' to '.$unit.'.');
        }

        return $unit::fromBase($this->toBaseValue($this->value));
    }

    /**
     * The family's units, keyed by their symbol, which is also an identifier `from()` and `to()` take.
     *
     * @return array<string, class-string<Unit>>
     */
    public static function units(): array
    {
        $units = [];

        foreach (array_keys(static::IDENTIFIERS) as $unit) {
            $units[new $unit(0)->symbol] = $unit;
        }

        return $units;
    }

    /**
     * The unit an identifier names in this family, or null when it names none.
     *
     * @param  string  $identifier  A lowercased identifier, as `IDENTIFIERS` registers it.
     * @return class-string<Unit>|null
     */
    public static function classFromIdentifier(string $identifier): ?string
    {
        if (isset(self::$identifiers[static::class]) === false) {
            self::$identifiers[static::class] = [];

            foreach (static::IDENTIFIERS as $unit => $identifiers) {
                self::$identifiers[static::class] += array_fill_keys($identifiers, $unit);
            }
        }

        return self::$identifiers[static::class][$identifier] ?? null;
    }

    /**
     * Creates an instance from a value expressed in the family's base unit.
     *
     * @param  float|int  $value  The value in the family's base unit.
     * @return static The created unit instance.
     */
    public static function fromBase(float|int $value): static
    {
        return new static((new static(0))->fromBaseValue($value));
    }

    /**
     * Resolves the family a unit belongs to, such as Length for Kilometer.
     *
     * @param  class-string<Unit>  $unit  The unit to resolve the family of.
     * @return class-string<Unit> The family the unit belongs to.
     */
    protected static function familyOf(string $unit): string
    {
        if (isset(self::$families[$unit])) {
            return self::$families[$unit];
        }

        $family = $unit;
        $parent = get_parent_class($family);

        while ($parent !== false && $parent !== Unit::class && is_a($parent, Unit::class, true)) {
            $family = $parent;
            $parent = get_parent_class($family);
        }

        return self::$families[$unit] = $family;
    }

    /**
     * Checks that a unit given to one of the family's own static methods, such as `Length::max()`,
     * belongs to that family. Converting would check the others, but not a value that is never converted.
     *
     * @param  string  $action  What was being done with the unit, for the message.
     *
     * @throws IncompatibleUnitException If the unit belongs to another family.
     */
    protected static function ensureInFamily(Unit $unit, string $action): void
    {
        if (static::familyOf($unit::class) !== static::familyOf(static::class)) {
            throw new IncompatibleUnitException("Cannot $action ".$unit::class.' because it does not belong to '.static::familyOf(static::class).'.');
        }
    }

    /**
     * Resolves a shorthand identifier or fully qualified class name to a unit class.
     *
     * Identifiers come from user input, so whitespace is normalized rather than matched
     * literally: the outside is stripped and interior runs collapse to the single space
     * the multi-word identifiers are registered with.
     *
     * Only a concrete unit resolves: a family such as Length is abstract, so naming one
     * is as much a mistake as naming a class that is not a unit at all.
     *
     * @param  string  $unit  The identifier of the unit, which can be a shorthand or fully qualified name.
     * @return class-string<Unit> The resolved unit class.
     *
     * @throws InvalidUnitException If the specified unit does not exist.
     */
    protected static function resolveUnitClass(string $unit): string
    {
        $unit = static::squish($unit);

        if (str_contains($unit, '\\')) {
            if (is_a($unit, Unit::class, true) === false || ($class = new ReflectionClass($unit))->isAbstract()) {
                throw new InvalidUnitException("Unit $unit does not exist.");
            }

            // Class names are case-insensitive; the declared spelling keeps the caches to one entry per class.
            return $class->getName();
        }

        return static::classFromIdentifier(strtolower($unit)) ?? throw new InvalidUnitException("Unit $unit does not exist.");
    }

    /**
     * Snake-cases the part of a magic method name that follows its prefix, so `toNauticalMiles()`
     * looks up the `nautical_miles` identifier.
     */
    protected static function identifierFromMethod(string $method, string $prefix): string
    {
        return strtolower((string) preg_replace('/(.)(?=[A-Z])/u', '$1_', substr($method, strlen($prefix))));
    }

    /**
     * The unit a magic method names, or null when it names none. Remembered per class, as method
     * names come from code and so stay few.
     *
     * @return class-string<Unit>|null
     */
    protected static function unitOfMagicMethod(string $method, string $prefix): ?string
    {
        $key = static::class.'::'.$method;

        if (isset(self::$magicMethods[$key])) {
            return self::$magicMethods[$key];
        }

        $unit = static::classFromIdentifier(static::identifierFromMethod($method, $prefix));

        return $unit === null ? null : self::$magicMethods[$key] = $unit;
    }

    /**
     * Trims the ends and collapses interior whitespace runs — including the non-breaking kind —
     * to a single space.
     */
    protected static function squish(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    // -----------------

    /**
     * Formats the value with the specified precision and optionally appends the unit symbol.
     *
     * @param  bool  $symbol  Whether to append the unit symbol to the formatted value.
     * @param  int|null  $precision  The number of decimal places to format the value to.
     * @param  string|null  $locale  The locale to use for number formatting, or null for the default locale.
     * @return string The formatted value as a string.
     */
    public function format(bool $symbol = true, ?int $precision = null, ?string $locale = null): string
    {
        // `formatter()` written out, since the call alone would cost `format()` some 2%.
        $locale ??= class_exists(Number::class) ? Number::defaultLocale() : Locale::getDefault();

        if (isset(self::$formatters[$locale]) === false && count(self::$formatters) >= 16) {
            unset(self::$formatters[array_key_first(self::$formatters)]);
        }

        $formatter = self::$formatters[$locale] ??= new NumberFormatter($locale, NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision ?? $this->precision);

        // Rounded by `round()`, so a tie goes away from zero as it does there rather than to even as
        // intl would, and a value rounded to zero prints without a minus sign.
        $number = (string) $formatter->format($this->roundedValue($precision));

        return $symbol ? rtrim($number.' '.$this->symbol) : $number;
    }

    /**
     * Formats the value with the unit's name, in the locale's language and plural as CLDR has them:
     * "1.50 kilometers", or "1,50 kilometer" in Dutch. A unit CLDR has no name for gets its symbol,
     * as `format()` writes it.
     *
     * @param  int|null  $precision  The number of decimal places to format the value to.
     * @param  string|null  $locale  The locale to use for number formatting, or null for the default locale.
     */
    public function formatLong(?int $precision = null, ?string $locale = null): string
    {
        $locale ??= class_exists(Number::class) ? Number::defaultLocale() : Locale::getDefault();
        $precision ??= $this->precision;
        $digits = $precision > 0 ? '.'.str_repeat('0', $precision) : 'precision-integer';
        $pattern = '{0, number, ::'.$this->skeleton()." unit-width-full-name $digits}";
        $key = $locale.$pattern;

        if (array_key_exists($key, self::$messageFormatters) === false && count(self::$messageFormatters) >= 16) {
            unset(self::$messageFormatters[array_key_first(self::$messageFormatters)]);
        }

        // A unit without a name gives a skeleton intl rejects, and so does one an older intl cannot name.
        $formatter = array_key_exists($key, self::$messageFormatters)
            ? self::$messageFormatters[$key]
            : self::$messageFormatters[$key] = MessageFormatter::create($locale, $pattern);

        // Rounded by `round()`, as `format()` is.
        $long = $formatter?->format([$this->roundedValue($precision)]);

        return is_string($long) ? $long : $this->format(precision: $precision, locale: $locale);
    }

    /**
     * The ICU number skeleton stem that names the unit, for `formatLong()`.
     */
    protected function skeleton(): string
    {
        return 'unit/'.static::CLDR_UNIT;
    }

    /**
     * The decimal formatter for the locale given, or else for the ambient one: whatever
     * `Illuminate\Support\Number` is set to when that class is available, and intl's default otherwise.
     */
    private static function formatter(?string $locale): NumberFormatter
    {
        $locale ??= class_exists(Number::class) ? Number::defaultLocale() : Locale::getDefault();

        if (isset(self::$formatters[$locale]) === false && count(self::$formatters) >= 16) {
            unset(self::$formatters[array_key_first(self::$formatters)]);
        }

        return self::$formatters[$locale] ??= new NumberFormatter($locale, NumberFormatter::DECIMAL);
    }

    // -----------------

    abstract protected function toBaseValue(float|int $value): float|int;

    abstract protected function fromBaseValue(float|int $value): float|int;

    // -----------------

    /**
     * Converts the current value to its base unit representation.
     *
     * @return Unit The base unit of the current value.
     */
    public function toBaseUnit(): Unit
    {
        return new $this->baseUnit($this->toBaseValue($this->value));
    }
}
