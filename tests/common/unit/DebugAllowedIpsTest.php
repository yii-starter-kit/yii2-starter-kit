<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\helpers\Env;

/**
 * Checks the address list that Gii and the debug toolbar are limited to.
 */
class DebugAllowedIpsTest extends Unit
{
    private const DEFAULT_LIST = ['127.0.0.1', '::1', '10.*', '172.16.0.0/12', '192.168.*'];

    private $env;
    private $server;

    protected function _before()
    {
        $this->env = $_ENV;
        $this->server = $_SERVER;
        unset($_ENV['DEBUG_ALLOWED_IPS'], $_SERVER['DEBUG_ALLOWED_IPS']);
        Env::flush();
    }

    protected function _after()
    {
        $_ENV = $this->env;
        $_SERVER = $this->server;
        Env::flush();
    }

    private function loadDebugIps()
    {
        $config = require YII_APP_BASE_PATH . '/common/config/web.php';

        return $config['modules']['debug']['allowedIPs'];
    }

    public function testDefaultListCoversLoopbackAndPrivateRanges()
    {
        $this->assertSame(self::DEFAULT_LIST, $this->loadDebugIps());
    }

    public function testListIsTrimmedAndEmptyEntriesAreDropped()
    {
        $_ENV['DEBUG_ALLOWED_IPS'] = ' 127.0.0.1 , 10.* ,';

        $this->assertSame(['127.0.0.1', '10.*'], $this->loadDebugIps());
    }

    public function testEmptyVariableAllowsNobody()
    {
        $_ENV['DEBUG_ALLOWED_IPS'] = '';

        $this->assertSame([], $this->loadDebugIps());
    }

    public function testDefaultListDoesNotAllowPublicAddresses()
    {
        foreach (['203.0.113.10', '172.32.0.1', '8.8.8.8'] as $ip) {
            $this->assertFalse($this->ipIsAllowed($ip), $ip);
        }
        foreach (['127.0.0.1', '10.1.2.3', '172.16.0.5', '172.31.255.1', '192.168.1.20'] as $ip) {
            $this->assertTrue($this->ipIsAllowed($ip), $ip);
        }
    }

    private function ipIsAllowed($ip)
    {
        foreach ($this->loadDebugIps() as $filter) {
            if ($filter === '*' || $filter === $ip || (($pos = strpos($filter, '*')) !== false && !strncmp($ip, $filter, $pos))
                || (strpos($filter, '/') !== false && \yii\helpers\IpHelper::inRange($ip, $filter))) {
                return true;
            }
        }

        return false;
    }
}
