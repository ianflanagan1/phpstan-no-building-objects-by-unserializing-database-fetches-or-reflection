<?php

namespace Fixture;

function reported(\Closure $closure, \PDOStatement $statement, \mysqli_result $result, \ReflectionClass $class, array $unknown): void
{
    \mysqli_fetch_object();
    \pg_fetch_object();
    $statement->fetchObject();
    $result->fetch_object();
    $statement->fetchAll(\PDO::FETCH_CLASS);
    $statement->setFetchMode(\PDO::FETCH_INTO, $closure);
    unserialize('');
    $class->newInstanceWithoutConstructor();
    $class->newLazyGhost($closure);
    $class->newLazyProxy($closure);
    $class->resetAsLazyGhost($closure, $closure);
    $class->resetAsLazyProxy($closure, $closure);
    unserialize('', ['allowed_classes' => true]);
    unserialize('', ['max_depth' => 1]);
    unserialize(options: ['allowed_classes' => [\DateTime::class]], data: '');
    unserialize('', $unknown);
}

function allowed(\PDOStatement $statement, \ReflectionClass $class): void
{
    unserialize('', ['allowed_classes' => false]);
    unserialize('', ['allowed_classes' => false, 'max_depth' => 1]);
    unserialize(options: ['allowed_classes' => false], data: '');
    $statement->fetchAll(\PDO::FETCH_ASSOC);
    $class->newInstance();
}

function callables(): void
{
    unserialize(...);
}
