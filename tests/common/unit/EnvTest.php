<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\helpers\Env;
use InvalidArgumentException;

/**
 * Covers the replacement for the removed global `env` helper.
 *
 * Assertions are called statically: on PHPUnit 9 they are static methods, and
 * `$this->assert*()` is reported by PHPStan as a dynamic call to a static one.
 */
class EnvTest extends Unit
{
    /**
     * Prefix keeps the test keys away from the real `.env` variables.
     */
    private const PREFIX = 'YSK_TEST_ENV_';

    /**
     * @var array<string, array> Superglobals as they were before the test.
     */
    private array $_snapshot = [];

    protected function _before(): void
    {
        $this->_snapshot = ['env' => $_ENV, 'server' => $_SERVER];
        Env::flush();
    }

    protected function _after(): void
    {
        $_ENV = $this->_snapshot['env'];
        $_SERVER = $this->_snapshot['server'];
        Env::flush();
    }

    public function testEnvSuperglobalWinsOverServer()
    {
        $_ENV[self::PREFIX . 'ORDER'] = 'from-env';
        $_SERVER[self::PREFIX . 'ORDER'] = 'from-server';

        self::assertSame('from-env', Env::get(self::PREFIX . 'ORDER'));
    }

    public function testServerSuperglobalUsedWhenEnvIsMissing()
    {
        $_SERVER[self::PREFIX . 'SERVER_ONLY'] = 'from-server';

        self::assertSame('from-server', Env::get(self::PREFIX . 'SERVER_ONLY'));
    }

    public function testDefaultReturnedForMissingKey()
    {
        self::assertNull(Env::get(self::PREFIX . 'MISSING'));
        self::assertSame('fallback', Env::get(self::PREFIX . 'MISSING', 'fallback'));
    }

    public function testMissingKeyDoesNotCacheTheDefault()
    {
        // The default is per call, so a first call without one must not shadow
        // a later call that passes one.
        self::assertNull(Env::get(self::PREFIX . 'LATE'));
        self::assertSame('fallback', Env::get(self::PREFIX . 'LATE', 'fallback'));
    }

    public function testResolvedValueIsCachedUntilFlush()
    {
        $key = self::PREFIX . 'CACHED';

        $_SERVER[$key] = 'first';
        $beforeChange = Env::get($key);

        $_SERVER[$key] = 'second';
        $afterChange = Env::get($key);

        Env::flush();
        $afterFlush = Env::get($key);

        self::assertEquals(['first', 'first', 'second'], [$beforeChange, $afterChange, $afterFlush]);
    }

    public function testStringCastsAndFallsBack()
    {
        $_ENV[self::PREFIX . 'NUMBER'] = 42;

        self::assertSame('42', Env::string(self::PREFIX . 'NUMBER'));
        self::assertNull(Env::string(self::PREFIX . 'MISSING'));
        self::assertSame('default', Env::string(self::PREFIX . 'MISSING', 'default'));
    }

    /**
     * @dataProvider boolProvider
     */
    public function testBoolCoercion($value, $expected)
    {
        $_ENV[self::PREFIX . 'BOOL'] = $value;

        self::assertSame($expected, Env::bool(self::PREFIX . 'BOOL'));
    }

    public static function boolProvider(): array
    {
        return [
            'one' => ['1', true],
            'true' => ['true', true],
            'on' => ['on', true],
            'yes' => ['yes', true],
            'zero' => ['0', false],
            'false' => ['false', false],
            'off' => ['off', false],
            'empty' => ['', false],
            'unrecognised' => ['anything-else', false],
        ];
    }

    public function testBoolReturnsDefaultWhenMissing()
    {
        self::assertFalse(Env::bool(self::PREFIX . 'MISSING'));
        self::assertTrue(Env::bool(self::PREFIX . 'MISSING', true));
    }

    public function testIntCastsAndFallsBack()
    {
        $_ENV[self::PREFIX . 'INT'] = '1600';

        self::assertSame(1600, Env::int(self::PREFIX . 'INT'));
        self::assertSame(0, Env::int(self::PREFIX . 'MISSING'));
        self::assertSame(7, Env::int(self::PREFIX . 'MISSING', 7));
    }

    public function testRequiredReturnsTheValue()
    {
        $_ENV[self::PREFIX . 'REQUIRED'] = 'value';

        self::assertSame('value', Env::required(self::PREFIX . 'REQUIRED'));
    }

    public function testRequiredThrowsWhenMissing()
    {
        self::expectException(InvalidArgumentException::class);

        Env::required(self::PREFIX . 'MISSING');
    }

    public function testRequiredThrowsWhenBlank()
    {
        $_ENV[self::PREFIX . 'BLANK'] = '   ';

        self::expectException(InvalidArgumentException::class);

        Env::required(self::PREFIX . 'BLANK');
    }
}
