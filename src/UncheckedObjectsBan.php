<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBuildingObjectsByUnserializingDatabaseFetchesOrReflection;

use IanFlanagan\PhpstanNameBans\Report;
use IanFlanagan\PhpstanNameBans\UseBan;
use Override;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;
use PHPStan\Type\Constant\ConstantStringType;

final readonly class UncheckedObjectsBan implements UseBan
{
    #[Override]
    public function names(): array
    {
        return [
            'mysqli_fetch_object()',
            'pg_fetch_object()',
            'PDOStatement::fetchObject()',
            'mysqli_result::fetch_object()',
            'PDO::FETCH_CLASS',
            'PDO::FETCH_INTO',
            'unserialize()',
            'ReflectionClass::newInstanceWithoutConstructor()',
            'ReflectionClass::newLazyGhost()',
            'ReflectionClass::newLazyProxy()',
            'ReflectionClass::resetAsLazyGhost()',
            'ReflectionClass::resetAsLazyProxy()',
        ];
    }

    #[Override]
    public function allows(string $name, Expr $use, Scope $scope): bool
    {
        // An object is built only from classes the call allows
        return $name === 'unserialize()' && $use instanceof FuncCall && self::allowsNoClasses($use, $scope);
    }

    #[Override]
    public function report(string $name): Report
    {
        return match ($name) {
            'mysqli_fetch_object()', 'pg_fetch_object()', 'PDOStatement::fetchObject()', 'mysqli_result::fetch_object()' => new Report('noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use', 'has the database driver build an object without its factory method', 'Fetch the row as an array and pass its values to the factory method.'),
            'PDO::FETCH_CLASS', 'PDO::FETCH_INTO' => new Report('noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use', 'has PDO set an object\'s properties without its factory method', 'Fetch the row as an array and pass its values to the factory method.'),
            'unserialize()' => new Report('noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use', 'builds whatever classes the data names, without their factory methods', 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'),
            'ReflectionClass::newInstanceWithoutConstructor()' => new Report('noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use', 'builds an object without its constructor', 'Call the class\'s factory method.'),
            default => new Report('noBuildingObjectsByUnserializingDatabaseFetchesOrReflection.use', 'makes a lazy object, whose first property read or write runs an initializer its class doesn\'t declare', 'Build the object with its factory method where the code needs it. To put off costly work, pass a Closure that does it, and call that where the value is needed.'),
        };
    }

    private static function allowsNoClasses(FuncCall $call, Scope $scope): bool
    {
        foreach ($call->getArgs() as $position => $arg) {
            if ($arg->name === null ? $position === 1 : $arg->name->name === 'options') {
                $allowed = new ConstantStringType('allowed_classes');
                $options = $scope->getType($arg->value);

                return $options->hasOffsetValueType($allowed)->yes() && $options->getOffsetValueType($allowed)->isFalse()->yes();
            }
        }

        return false;
    }
}
