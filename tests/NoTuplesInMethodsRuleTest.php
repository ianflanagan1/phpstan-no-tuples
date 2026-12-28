<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests;

use IanFlanagan\PhpstanRules\NoTuples\NoTuplesInMethodsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoTuplesInMethodsRule>
 */
final class NoTuplesInMethodsRuleTest extends RuleTestCase
{
    private const string TIP = 'Declare a class with a property for each value, and use that.';

    public function test_a_tuple_a_method_takes_or_returns_is_reported_where_its_type_is_decided(): void
    {
        $this->analyse([__DIR__ . '/data/methods.php'], [
            [self::returned('split', 'array{int, int}'), 21, self::TIP],
            [self::parameter('range', 'array{int, int}'), 26, self::TIP],
            [self::parameter('numbered', 'array{0: string, 1?: int}'), 42, self::TIP],
            [self::parameter('rows', 'array{string, int}'), 43, self::TIP],
            [self::parameter('each', 'array{string, int}'), 44, self::TIP],
            [self::parameter('nested', 'array{int, int}'), 45, self::TIP],
            [self::parameter('box', 'array{int, string}'), 46, self::TIP],
            [self::parameter('either', 'array{int, int}'), 47, self::TIP],
            [self::parameter('mixed', 'array{0: string, name: string}'), 48, self::TIP],
            [self::parameter('single', 'array{int}'), 49, self::TIP],
            [self::returned('hidden', 'array{int, int}'), 70, self::TIP],
            [self::parameter('range', 'array{int, int}'), 78, self::TIP],
            [self::parameter('added', 'array{int, int}'), 97, self::TIP],
            [self::parameter('range', 'array{int, int}'), 108, self::TIP],
            [self::returned('hidden', 'array{int, int}'), 119, self::TIP],
            [self::returned('split', 'array{int, int}'), 160, self::TIP],
            [self::parameter('range', 'array{int, int}'), 171, self::TIP],
            [self::parameter('range', 'array{int, int}'), 179, self::TIP],
            [self::parameter('other', 'array{int, int}'), 210, self::TIP],
            [self::parameter('range', 'array{int, int}'), 225, self::TIP],
        ]);
    }

    public function test_a_type_declared_outside_the_project_and_the_rows_of_a_data_provider_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/outside.php'], [
            [self::returned('slow', 'array{int, string}'), 83, self::TIP],
            [self::returned('row', 'array{int, string}'), 99, self::TIP],
        ]);
    }

    public function test_a_plain_data_classs_constructor_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/properties.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoTuplesInMethodsRule::class);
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
