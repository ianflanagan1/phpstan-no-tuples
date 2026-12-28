<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Param;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use PHPStan\Type\TypeTraverser;
use PHPStan\Type\VerbosityLevel;

/**
 * An array shape with a value under an integer key, such as `array{int, string}`, which only its
 * place in the array tells apart from the others
 */
final readonly class Tuple
{
    private const string TIP = 'Declare a class with a property for each value, and use that.';

    private function __construct()
    {
    }

    /**
     * The first tuple a declared type holds, as PHPStan writes it: the type itself, or one in a union, a
     * collection, a shape or another class's type arguments. Null where it holds none. What a
     * function type takes and returns isn't held by it.
     */
    public static function in(Type $declared): ?string
    {
        $found = [];

        TypeTraverser::map($declared, static function (Type $type, callable $traverse) use (&$found): Type {
            foreach ($type->getConstantArrays() as $shape) {
                foreach ($shape->getKeyTypes() as $key) {
                    if ($key->isInteger()->yes()) {
                        $found[] = $shape->describe(VerbosityLevel::value());
                    }
                }
            }

            return $type->isCallable()->yes() ? $type : $traverse($type);
        });

        return $found[0] ?? null;
    }

    public static function parameterError(Param $param, string $tuple): IdentifierRuleError
    {
        return RuleErrorBuilder::message(sprintf(
            'The parameter `$%s` takes values that only their position tells apart: `%s`.',
            $param->var instanceof Variable && is_string($param->var->name) ? $param->var->name : '',
            $tuple,
        ))
            ->identifier('noTuples.parameter')
            ->line($param->getStartLine())
            ->tip(self::TIP)
            ->build();
    }

    public static function returnError(Identifier $function, string $tuple): IdentifierRuleError
    {
        return RuleErrorBuilder::message(sprintf('`%s()` returns values that only their position tells apart: `%s`.', $function->toString(), $tuple))
            ->identifier('noTuples.return')
            ->line($function->getStartLine())
            ->tip(self::TIP)
            ->build();
    }

    public static function propertyError(string $property, int $line, string $tuple): IdentifierRuleError
    {
        return RuleErrorBuilder::message(sprintf('The property `$%s` holds values that only their position tells apart: `%s`.', $property, $tuple))
            ->identifier('noTuples.property')
            ->line($line)
            ->tip(self::TIP)
            ->build();
    }
}
