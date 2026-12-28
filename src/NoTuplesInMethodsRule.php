<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Rules\Rule;

/**
 * Reports each parameter of a method whose type holds a tuple, and a return type that does. One
 * whose type something else decides is left alone: the signature the method overrides, or PHPUnit,
 * which passes each row of a data provider as positional arguments. So is one of a plain-data
 * class's constructor. A promoted parameter is a property, and reported as that.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoTuplesInMethodsRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getClassReflection();
        $method = $node->getMethodReflection();
        $declaration = $node->getOriginalNode();
        $name = $method->getName();

        if ($name === '__construct' && PlainData::is($class)) {
            return [];
        }

        $above = self::above($class, $name);
        $errors = [];

        foreach ($method->getParameters() as $position => $parameter) {
            $tuple = Tuple::in($parameter->getType());

            if ($tuple === null || $declaration->params[$position]->isPromoted() || self::isParameterDecidedBy($above, $position)) {
                continue;
            }

            $errors[] = Tuple::parameterError($declaration->params[$position], $tuple);
        }

        $returned = Tuple::in($method->getReturnType());

        if ($returned !== null && ! self::isReturnDecidedBy($above) && ! self::isDataProvider($class, $name)) {
            $errors[] = Tuple::returnError($declaration->name, $returned);
        }

        return $errors;
    }

    /**
     * The methods above the class's one that PHP holds its signature to
     *
     * @return list<ExtendedMethodReflection>
     */
    private static function above(ClassReflection $class, string $method): array
    {
        $above = [];

        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (! $ancestor->hasNativeMethod($method)) {
                continue;
            }

            $inherited = $ancestor->getNativeMethod($method);

            // PHP holds a constructor only to an abstract one or an interface's, and no method to
            // a private one.
            if (! $inherited->isPrivate() && ($method !== '__construct' || self::isAbstract($inherited))) {
                $above[] = $inherited;
            }
        }

        return $above;
    }

    private static function isAbstract(ExtendedMethodReflection $method): bool
    {
        $abstract = $method->isAbstract();

        return $method->getDeclaringClass()->isInterface() || (is_bool($abstract) ? $abstract : $abstract->yes());
    }

    /**
     * Whether one of the methods has a parameter in the place, and is declared outside the project or
     * takes a tuple there itself, which is reported there
     *
     * @param list<ExtendedMethodReflection> $above
     */
    private static function isParameterDecidedBy(array $above, int $position): bool
    {
        foreach ($above as $method) {
            $parameter = $method->getVariants()[0]->getParameters()[$position] ?? null;

            if ($parameter !== null && (OutsideCode::declares($method->getDeclaringClass()) || Tuple::in($parameter->getType()) !== null)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether one of the methods is declared outside the project, or returns a tuple itself, which is
     * reported there
     *
     * @param list<ExtendedMethodReflection> $above
     */
    private static function isReturnDecidedBy(array $above): bool
    {
        foreach ($above as $method) {
            if (OutsideCode::declares($method->getDeclaringClass()) || Tuple::in($method->getVariants()[0]->getReturnType()) !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether a `#[DataProvider]` attribute in the class names the method
     */
    private static function isDataProvider(ClassReflection $class, string $method): bool
    {
        foreach ($class->getNativeReflection()->getMethods() as $test) {
            foreach ($test->getAttributes() as $attribute) {
                if ($attribute->getName() === 'PHPUnit\Framework\Attributes\DataProvider' && in_array($method, $attribute->getArguments(), true)) {
                    return true;
                }
            }
        }

        return false;
    }
}
