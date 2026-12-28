<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests\data;

interface Unnamed
{
}

interface Ranged
{
    /** @var array{int, int} */
    public array $range { get; }                               // reported
}

abstract class WithPrivateRange
{
    private int $range = 0;
}

final class DecidedByTheLastAbove extends WithPrivateRange implements Unnamed, Ranged
{
    /** @var array{int, int} */
    public array $range = [1, 2];
}
