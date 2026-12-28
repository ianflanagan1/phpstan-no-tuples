<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests\data;

use ArrayAccess;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Constraint\Constraint;
use PHPUnit\Framework\MockObject\Invocation;
use PHPUnit\Framework\MockObject\Stub\Stub;
use PHPUnit\Framework\TestCase;

/**
 * @implements ArrayAccess<int, mixed>
 */
abstract class PhpsInterface implements ArrayAccess
{
    /**
     * @param array{int, int} $value
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
    }

    /**
     * @return array{int, int}
     */
    public function offsetGet(mixed $offset): array
    {
        return [1, 2];
    }
}

abstract class PackagesClass extends Constraint implements Stub
{
    /**
     * @param array{int, int} $other
     */
    protected function matches(mixed $other): bool
    {
        return true;
    }

    /**
     * @return array{int, int}
     */
    public function invoke(Invocation $invocation): array
    {
        return [1, 2];
    }
}

final class SplitTest extends TestCase
{
    /**
     * @return iterable<array{int, string}>
     */
    public static function cases(): iterable
    {
        yield [1, 'a'];
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function namedCases(): array
    {
        return ['one' => [1, 'a']];
    }

    #[Group('slow')]
    #[DataProvider('cases')]
    #[DataProvider('namedCases')]
    public function test_split(int $number, string $letter): void
    {
    }

    /**
     * @return iterable<array{int, string}>
     */
    public static function slow(): iterable                    // reported: a group, not a provider
    {
        yield [1, 'a'];
    }
}

final class SlowTest extends TestCase
{
    #[Group('slow')]
    public function test_nothing(): void
    {
    }

    /**
     * @return array{int, string}
     */
    private static function row(): array                      // reported: the class has no provider
    {
        return [1, 'a'];
    }
}
