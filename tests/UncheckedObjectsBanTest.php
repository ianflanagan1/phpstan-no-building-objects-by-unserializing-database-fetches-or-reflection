<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBuildingObjectsByUnserializingDatabaseFetchesOrReflection\Tests;

use IanFlanagan\PhpstanNameBans\BannedFunctionCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedStaticMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedUsesRule;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The rules as rules.neon registers them
 *
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class UncheckedObjectsBanTest extends RuleTestCase
{
    /**
     * @var class-string<Rule<covariant Node>>
     */
    private string $rule = BannedUsesRule::class;

    public function test_each_banned_use_is_reported_with_what_to_write_instead(): void
    {
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`mysqli_fetch_object()` has the database driver build an object without its factory method.', 7, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`pg_fetch_object()` has the database driver build an object without its factory method.', 8, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`PDOStatement::fetchObject()` has the database driver build an object without its factory method.', 9, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`mysqli_result::fetch_object()` has the database driver build an object without its factory method.', 10, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`PDO::FETCH_CLASS` has PDO set an object\'s properties without its factory method.', 11, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`PDO::FETCH_INTO` has PDO set an object\'s properties without its factory method.', 12, 'Fetch the row as an array and pass its values to the factory method.'],
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 13, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 19, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 20, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 21, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 22, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
            ['`ReflectionClass::newInstanceWithoutConstructor()` builds an object without its constructor.', 14, 'Call the class\'s factory method.'],
            ['`ReflectionClass::newLazyGhost()` makes a lazy object, whose first property read or write runs an initializer its class doesn\'t declare.', 15, 'Build the object with its factory method where the code needs it. To put off costly work, pass a Closure that does it, and call that where the value is needed.'],
            ['`ReflectionClass::newLazyProxy()` makes a lazy object, whose first property read or write runs an initializer its class doesn\'t declare.', 16, 'Build the object with its factory method where the code needs it. To put off costly work, pass a Closure that does it, and call that where the value is needed.'],
            ['`ReflectionClass::resetAsLazyGhost()` makes a lazy object, whose first property read or write runs an initializer its class doesn\'t declare.', 17, 'Build the object with its factory method where the code needs it. To put off costly work, pass a Closure that does it, and call that where the value is needed.'],
            ['`ReflectionClass::resetAsLazyProxy()` makes a lazy object, whose first property read or write runs an initializer its class doesn\'t declare.', 18, 'Build the object with its factory method where the code needs it. To put off costly work, pass a Closure that does it, and call that where the value is needed.'],
        ]);
    }

    public function test_a_first_class_callable_is_reported_too(): void
    {
        $this->rule = BannedFunctionCallablesRule::class;
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`unserialize()` builds whatever classes the data names, without their factory methods.', 36, 'Pass `[\'allowed_classes\' => false]`, or decode JSON and pass its values to a factory method.'],
        ]);
    }

    /**
     * @param class-string<Rule<covariant Node>> $rule
     */
    #[DataProvider('rules')]
    public function test_the_ban_is_registered_with_each_rule_that_finds_uses(string $rule): void
    {
        $this->assertContains(self::getContainer()->getByType($rule), self::getContainer()->getServicesByTag('phpstan.rules.rule'));
    }

    /**
     * @return array<string, array{class-string<Rule<covariant Node>>}>
     */
    public static function rules(): array
    {
        return [
            'calls' => [BannedUsesRule::class],
            'callables of functions' => [BannedFunctionCallablesRule::class],
            'callables of methods' => [BannedMethodCallablesRule::class],
            'callables of static methods' => [BannedStaticMethodCallablesRule::class],
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon', __DIR__ . '/php.neon'];
    }

    /**
     * @return Rule<covariant Node>
     */
    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType($this->rule);
    }
}
