<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples;

use PHPStan\Reflection\ClassReflection;

/**
 * Tells code the project doesn't write: PHP's own, and a package's
 */
final readonly class OutsideCode
{
    private function __construct()
    {
    }

    public static function declares(ClassReflection $class): bool
    {
        return $class->isBuiltin() || preg_match('~[/\\\\]vendor[/\\\\]~', $class->getFileName() ?? '') === 1;
    }
}
