<?php
declare(strict_types=1);

namespace Slim\Tests;

use Prophecy\PhpUnit\ProphecyTrait;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    use ProphecyTrait;

    final protected function assertAttributeContains(mixed $expected, string $property, object $object): void
    {
        $this->runAttributeAssertions($object, $property, static function (mixed $value) use ($expected): void {
            self::assertContains($expected, $value);
        });
    }

    final protected function assertAttributeEquals(mixed $expected, string $property, object $object): void
    {
        $this->runAttributeAssertions($object, $property, static function (mixed $value) use ($expected): void {
            self::assertEquals($expected, $value);
        });
    }

    final protected function assertAttributeSame(mixed $expected, string $property, object $object): void
    {
        $this->runAttributeAssertions($object, $property, static function (mixed $value) use ($expected): void {
            self::assertSame($expected, $value);
        });
    }

    final protected function assertAttributeNotSame(mixed $expected, string $property, object $object): void
    {
        $this->runAttributeAssertions($object, $property, static function (mixed $value) use ($expected): void {
            self::assertNotSame($expected, $value);
        });
    }

    final protected function assertAttributeInstanceOf(string $expected, string $property, object $object): void
    {
        $this->runAttributeAssertions($object, $property, static function (mixed $value) use ($expected): void {
            self::assertInstanceOf($expected, $value);
        });
    }

    final protected function assertInternalType(string $expected, mixed $value): void
    {
        self::assertEquals($expected, gettype($value));
    }

    /**
     * @param callable(mixed $value):void $fn
     */
    private function runAttributeAssertions(object $object, string $property, callable $fn): void
    {
        $this->assertObjectHasProperty($property, $object);
        $value = new \ReflectionProperty($object, $property)->getValue($object);
        $fn($value);
    }
}
