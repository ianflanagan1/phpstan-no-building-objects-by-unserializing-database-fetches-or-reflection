# phpstan-no-building-objects-by-unserializing-database-fetches-or-reflection

A PHPStan rule that reports calls that build an object without its factory method. Such an object skips the checks its factory method makes, so it can hold what no other object of its class can.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-building-objects-by-unserializing-database-fetches-or-reflection
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-building-objects-by-unserializing-database-fetches-or-reflection/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

| Identifier | Reports |
|---|---|
| `noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use` | `mysqli_fetch_object()`, `pg_fetch_object()`, `PDOStatement::fetchObject()`, `mysqli_result::fetch_object()` |
| `noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use` | `PDO::FETCH_CLASS`, `PDO::FETCH_INTO` |
| `noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use` | `unserialize()` |
| `noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use` | `ReflectionClass::newInstanceWithoutConstructor()` |
| `noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use` | `ReflectionClass::newLazyGhost()`, `ReflectionClass::newLazyProxy()`, `ReflectionClass::resetAsLazyGhost()`, `ReflectionClass::resetAsLazyProxy()` |

A use is found however it is written: a call, a first-class callable such as `mysqli_fetch_object(...)`, or a callable named in a string or an array. A method is found on any class below the one listed.

`unserialize()` is allowed where PHPStan can tell that its options hold `'allowed_classes' => false`, since it then builds no object of the project's classes.

## What it doesn't find

- A fetch mode given as a number, such as `8` for `PDO::FETCH_CLASS`.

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
