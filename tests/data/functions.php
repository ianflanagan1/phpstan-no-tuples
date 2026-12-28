<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests\data;

/**
 * @param array{int, int} $range
 * @param array{from: int, to: int} $named
 * @return list{string, int}|null
 */
function split(array $named, array $range): ?array             // reported: $range, and the return type
{
    return null;
}

/**
 * @param list<string> $names
 * @return array{name: string, size: int}
 */
function named(array $names): array
{
    return ['name' => '', 'size' => 1];
}

/**
 * @return list<string>
 */
function threeNames(): array
{
    return ['a', 'b', 'c'];
}
