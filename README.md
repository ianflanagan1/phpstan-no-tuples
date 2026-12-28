# phpstan-no-tuples

PHPStan rules that report a tuple: an array shape whose values only their position tells apart, such as `array{int, int}`. Every caller has to know which value comes first, and one that reads two of the same type in the wrong order still type-checks. A class names each value once, where it is declared.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-tuples
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-tuples/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

A parameter, return value or property whose PHPDoc type is an array shape with an integer key, or holds one: in a union, a collection, another shape or a class's type arguments.

```php
/**
 * @return array{int, int}
 */
public function split(int $pence): array;      // reported

/**
 * @param list<array{string, int}> $rows
 */
public function save(array $rows): void;       // reported
```

| Identifier | Reports |
|---|---|
| `noTuples.parameter` | A parameter of a function or method |
| `noTuples.return` | The return type of a function or method |
| `noTuples.property` | A property, a promoted parameter among them |

`list{int, int}` and `array{0: int, 1?: int}` are tuples too. A type that a project's own class or interface declares is reported there, and not again in each class that takes it from there.

## What it allows

- a shape with only string keys: `array{from: int, to: int}`
- an array that isn't a shape: `list<int>`, `array<int, string>`
- a plain-data class's constructor and properties: a class with a public constructor, only readonly properties and no other method, such as one that holds a JSON request
- a parameter, return value or property that a class or interface of PHP's or of a package (one in a file under a `vendor/` directory) has, in a class that overrides, implements or redeclares it. A constructor counts only where that one is abstract or an interface's, since PHP holds it to no other.
- what a PHPUnit data provider returns, where a `#[DataProvider]` attribute in the same class names it: PHPUnit passes each row as positional arguments
- what a function type takes and returns: `Closure(array{int, int}): void`

## What it doesn't find

- a list of a fixed length that isn't declared as one: a function declared to return `list<int>` that returns `[$share, $remainder]`
- a tuple in the PHPDoc of a closure, which PHPStan doesn't read, or of a local variable

A data provider that only another class names, by `#[DataProviderExternal]` or from a subclass, is reported.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
