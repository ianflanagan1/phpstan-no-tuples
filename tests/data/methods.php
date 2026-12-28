<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests\data;

use Closure;

/**
 * @template T
 */
final class Box
{
}

interface Shares
{
    /**
     * @return array{int, int}
     */
    public function split(int $pence): array;                  // reported

    /**
     * @param array{int, int} $range
     */
    public function within(array $range): bool;                // reported
}

abstract class Methods
{
    /**
     * @param array{0: string, 1?: int} $numbered
     * @param list<array{string, int}> $rows
     * @param iterable<string, array{string, int}> $each
     * @param array{point: array{int, int}} $nested
     * @param Box<array{int, string}> $box
     * @param string|array{int, int} $either
     * @param array{0: string, name: string} $mixed
     * @param array{int} $single
     */
    abstract protected function every(
        array $numbered,                                       // reported
        array $rows,                                           // reported
        iterable $each,                                        // reported
        array $nested,                                         // reported
        Box $box,                                              // reported
        string|array $either,                                  // reported
        array $mixed,                                          // reported
        array $single,                                         // reported
    ): void;

    /**
     * @param list<int> $list
     * @param array{} $empty
     * @param array{a: int, b: string} $shape
     * @param array<0|1, string> $byNumber
     * @param Closure(array{int, int}): array{int, int} $closure
     * @param callable(array{int, int}): void $callable
     * @param array<int, string> $map
     * @return array{a: int, b: int}
     */
    public function allowed(array $list, array $empty, array $shape, array $byNumber, Closure $closure, callable $callable, array $map, mixed $any, $untyped): array
    {
        return ['a' => 1, 'b' => 2];
    }

    /**
     * @return array{int, int}
     */
    private function hidden(): array                           // reported
    {
        return [1, 2];
    }

    /**
     * @param array{int, int} $range
     */
    public function __construct(array $range)                  // reported
    {
    }
}

final class Implementer implements Shares
{
    /**
     * @return array{int, int}
     */
    public function split(int $pence): array
    {
        return [1, 2];
    }

    /**
     * @param array{int, int} $range
     * @param array{int, int} $added
     */
    public function within(array $range, array $added = [1, 2]): bool   // reported: $added
    {
        return true;
    }
}

abstract class Child extends Methods
{
    /**
     * @param array{int, int} $range
     */
    public function __construct(array $range)                  // reported: PHP holds no class to its parent's constructor
    {
    }

    protected function every(array $numbered, array $rows, iterable $each, array $nested, Box $box, string|array $either, array $mixed, array $single): void
    {
    }

    /**
     * @return array{int, int}
     */
    private function hidden(): array                           // reported: the parent's is private
    {
        return [1, 2];
    }
}

interface Unrelated
{
}

interface Loose
{
    public function split(int $pence): array;

    public function within(): bool;
}

abstract class DecidedByTheLastAbove implements Unrelated, Loose, Shares
{
    /**
     * @return array{int, int}
     */
    public function split(int $pence): array
    {
        return [1, 2];
    }

    /**
     * @param array{int, int} $range
     */
    public function within(array $range = [1, 2]): bool
    {
        return true;
    }
}

abstract class DecidesOnATuple implements Loose
{
    /**
     * @return array{int, int}
     */
    public function split(int $pence): array                   // reported: only this class returns a tuple
    {
        return [1, 2];
    }
}

interface MadeWithATuple
{
    /**
     * @param array{int, int} $range
     */
    public function __construct(array $range);                 // reported
}

abstract class AbstractlyMadeWithATuple
{
    /**
     * @param array{int, int} $range
     */
    abstract public function __construct(array $range);        // reported
}

final class MadeAsTheInterfaceSays implements MadeWithATuple
{
    /**
     * @param array{int, int} $range
     */
    public function __construct(array $range)
    {
    }
}

final class MadeAsTheClassSays extends AbstractlyMadeWithATuple
{
    /**
     * @param array{int, int} $range
     */
    public function __construct(array $range)
    {
    }
}

final class Range
{
    /**
     * @param array{int, int} $ends
     * @param array{int, int} $other
     */
    private function __construct(
        public readonly array $ends,
        array $other,                                          // reported
    ) {
    }
}

interface TakesAnyArray
{
    public function take(array $range): void;
}

abstract class DecidesToTakeATuple implements TakesAnyArray
{
    /**
     * @param array{int, int} $range
     */
    public function take(array $range): void                   // reported: only this class takes a tuple
    {
    }
}
