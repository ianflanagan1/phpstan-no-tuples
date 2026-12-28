<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests;

use IanFlanagan\PhpstanRules\NoTuples\NoTuplesInFunctionsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoTuplesInFunctionsRule>
 */
final class NoTuplesInFunctionsRuleTest extends RuleTestCase
{
    private const string TIP = 'Declare a class with a property for each value, and use that.';

    public function test_a_tuple_a_function_takes_or_returns_is_reported_and_a_shape_with_names_is_not(): void
    {
        $this->analyse([__DIR__ . '/data/functions.php'], [
            [self::parameter('range', 'array{int, int}'), 12, self::TIP],
            [self::returned('split', 'array{string, int}'), 12, self::TIP],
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
        return self::getContainer()->getByType(NoTuplesInFunctionsRule::class);
    }

    private static function parameter(string $name, string $tuple): string
    {
        return "The parameter `\${$name}` takes values that only their position tells apart: `{$tuple}`.";
    }

    private static function returned(string $name, string $tuple): string
    {
        return "`{$name}()` returns values that only their position tells apart: `{$tuple}`.";
    }
}
