<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use PHPStan\Reflection\ClassReflection;

/**
 * Tells a class that only holds what the outside reads or writes, such as a decoded JSON request:
 * one anyone may build, with only readonly properties and no method but the constructor
 */
final readonly class PlainData
{
    private function __construct()
    {
    }

    public static function is(ClassReflection $class): bool
    {
        $reflection = $class->getNativeReflection();
        $constructor = $reflection->getConstructor();
        $properties = $reflection->getProperties();

        if ($constructor === null || ! $constructor->isPublic() || count($reflection->getMethods()) > 1 || $properties === []) {
            return false;
        }

        foreach ($properties as $property) {
            if (! $property->isReadOnly()) {
                return false;
            }
        }

        return true;
    }
}
