<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;

/**
 * The debug module answers only to allowed addresses, and has no guest exception.
 */
class DebugAccessCest
{
    private const ADMINISTRATOR_ID = 1;
    private const ALLOWED_IP = '127.0.0.1';
    private const OTHER_IP = '203.0.113.10';
    // The index page needs stored debug data, which a functional run does not provide. This
    // action sits behind the same module check and answers 404 once access is granted.
    private const ROUTE = 'debug/default/download-mail';
    private const PARAMS = ['file' => 'missing.eml'];

    public function guestFromOtherAddressGetsForbidden(FunctionalTester $I)
    {
        $I->haveServerParameter('REMOTE_ADDR', self::OTHER_IP);
        $I->amOnRoute(self::ROUTE, self::PARAMS);
        $I->seeResponseCodeIs(403);
    }

    public function guestFromAllowedAddressIsSentToLogin(FunctionalTester $I)
    {
        $I->haveServerParameter('REMOTE_ADDR', self::ALLOWED_IP);
        $I->amOnRoute(self::ROUTE, self::PARAMS);
        $I->seeCurrentUrlMatches('~sign-in/login~');
    }

    public function administratorFromAllowedAddressPassesTheAddressCheck(FunctionalTester $I)
    {
        $I->haveServerParameter('REMOTE_ADDR', self::ALLOWED_IP);
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute(self::ROUTE, self::PARAMS);
        $I->seeResponseCodeIs(404);
    }

    public function administratorFromOtherAddressGetsForbidden(FunctionalTester $I)
    {
        $I->haveServerParameter('REMOTE_ADDR', self::OTHER_IP);
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute(self::ROUTE, self::PARAMS);
        $I->seeResponseCodeIs(403);
    }
}
