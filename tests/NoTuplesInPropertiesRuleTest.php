<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests;

use IanFlanagan\PhpstanRules\NoTuples\NoTuplesInPropertiesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\RequiresPhp;

/**
 * @extends RuleTestCase<NoTuplesInPropertiesRule>
 */
final class NoTuplesInPropertiesRuleTest extends RuleTestCase
{
    private const string TIP = 'Declare a class with a property for each value, and use that.';

    public function test_a_property_that_holds_a_tuple_is_reported_unless_a_plain_data_class_has_it(): void
    {
        $this->analyse([__DIR__ . '/data/properties.php'], [
            [self::property('range', 'array{int, int}'), 12, self::TIP],
            [self::property('rows', 'array{string, int}'), 15, self::TIP],
            [self::property('hidden', 'array{int, int}'), 26, self::TIP],
            [self::property('hidden', 'array{int, int}'), 38, self::TIP],
            [self::property('loose', 'array{int, int}'), 41, self::TIP],
            [self::property('ends', 'array{int, int}'), 50, self::TIP],
            [self::property('point', 'array{int, int}'), 90, self::TIP],
        ]);
    }

    #[RequiresPhp('>= 8.4.0')]
    public function test_a_property_an_interface_declares_is_reported_there_and_not_in_the_class_that_implements_it(): void
    {
        $this->analyse([__DIR__ . '/data/property-hooks.php'], [
            [self::property('range', 'array{int, int}'), 14, self::TIP],
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoTuplesInPropertiesRule::class);
    }

    private static function property(string $name, string $tuple): string
    {
        return "The property `\${$name}` holds values that only their position tells apart: `{$tuple}`.";
    }
}
