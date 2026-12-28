<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTuples\Tests\data;

use PhpParser\NameContext;

abstract class Properties
{
    /** @var array{int, int} */
    public array $range = [1, 2];                              // reported

    /** @var list<array{string, int}>|null */
    protected ?array $rows = null;                             // reported

    /** @var list<string> */
    protected array $names = [];

    /** @var array{a: int} */
    protected array $shape = ['a' => 1];

    protected $untyped = [1, 2];

    /** @var array{int, int} */
    private array $hidden = [1, 2];                            // reported

    /** @var array<mixed> */
    protected array $loose = [];
}

final class Redeclares extends Properties
{
    /** @var array{int, int} */
    public array $range = [3, 4];

    /** @var array{int, int} */
    private array $hidden = [1, 2];                            // reported: the parent's is private

    /** @var array{int, int} */
    protected array $loose = [1, 2];                           // reported: only this class makes it a tuple
}

final readonly class Checked
{
    /**
     * @param array{int, int} $ends
     */
    private function __construct(
        public array $ends,                                    // reported
    ) {
    }
}

final readonly class Request
{
    /**
     * @param array{int, int} $point
     */
    public function __construct(public array $point)
    {
    }
}

final class Row
{
    /** @var array{int, int} */
    public readonly array $point;

    /**
     * @param array{int, int} $point
     */
    public function __construct(array $point)
    {
        $this->point = $point;
    }
}

final class PackagesProperty extends NameContext
{
    /** @var array{int, int} */
    protected array $aliases = [1, 2];
}

final class Changeable
{
    /**
     * @param array{int, int} $point
     */
    public function __construct(public array $point)           // reported: the property isn't readonly
    {
    }
}
