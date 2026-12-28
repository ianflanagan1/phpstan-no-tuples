<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\ClassPropertyNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;

/**
 * Reports each property whose type holds a tuple. One of a plain-data class is left alone, as is
 * one whose type the property it redeclares decides.
 *
 * @implements Rule<ClassPropertyNode>
 */
final readonly class NoTuplesInPropertiesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return ClassPropertyNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getClassReflection();
        $name = $node->getName();
        $tuple = Tuple::in($class->getNativeProperty($name)->getReadableType());

        if ($tuple === null || PlainData::is($class) || self::isDecidedAbove($class, $name)) {
            return [];
        }

        return [Tuple::propertyError($name, $node->getStartLine(), $tuple)];
    }

    /**
     * Whether a class or interface above this one has the property, and either is outside the
     * project or has a tuple in it too, which is reported there
     */
    private static function isDecidedAbove(ClassReflection $class, string $property): bool
    {
        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (! $ancestor->hasNativeProperty($property)) {
                continue;
            }

            $inherited = $ancestor->getNativeProperty($property);

            if (! $inherited->isPrivate() && (OutsideCode::declares($inherited->getDeclaringClass()) || Tuple::in($inherited->getReadableType()) !== null)) {
                return true;
            }
        }

        return false;
    }
}
