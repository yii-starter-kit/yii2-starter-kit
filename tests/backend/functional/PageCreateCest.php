<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;

/**
 * The standalone page create route renders its form.
 */
class PageCreateCest
{
    private const MANAGER_ID = 2;

    public function createRouteRendersForm(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnRoute('/content/page/create');
        $I->seeResponseCodeIs(200);
        $I->seeElement('form input[name="Page[title]"]');
    }

    public function createRouteShowsValidationErrors(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnRoute('/content/page/create');
        $I->submitForm('form', ['Page[title]' => '', 'Page[body]' => '']);
        $I->seeResponseCodeIs(200);
        $I->seeElement('form input[name="Page[title]"]');
        $I->seeElement('.is-invalid, .has-error');
    }
}
