<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InFunctionNode;
use PHPStan\Rules\Rule;

/**
 * Reports each parameter of a function whose type holds a tuple, and a return type that does
 *
 * @implements Rule<InFunctionNode>
 */
final readonly class NoTuplesInFunctionsRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InFunctionNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $function = $node->getFunctionReflection();
        $declaration = $node->getOriginalNode();
        $errors = [];

        foreach ($function->getParameters() as $position => $parameter) {
            $tuple = Tuple::in($parameter->getType());

            if ($tuple !== null) {
                $errors[] = Tuple::parameterError($declaration->params[$position], $tuple);
            }
        }

        $returned = Tuple::in($function->getReturnType());

        if ($returned !== null) {
            $errors[] = Tuple::returnError($declaration->name, $returned);
        }

        return $errors;
    }
}
