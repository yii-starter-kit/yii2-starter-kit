<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;
use Yii;

/**
 * Only administrators may reach the rbac module.
 */
class RbacAccessCest
{
    private const MANAGER_ID = 2;
    private const ADMINISTRATOR_ID = 1;

    private const INDEX_ROUTES = [
        '/rbac/rbac-auth-assignment/index',
        '/rbac/rbac-auth-item/index',
        '/rbac/rbac-auth-item-child/index',
        '/rbac/rbac-auth-rule/index',
    ];

    public function managerCannotOpenRbacRoutes(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(403);
        }
    }

    public function managerCannotCreateAssignment(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);

        $I->sendAjaxPostRequest('/rbac/rbac-auth-assignment/create', [
            'RbacAuthAssignment' => [
                'item_name' => 'administrator',
                'user_id' => self::MANAGER_ID,
            ],
        ]);

        $I->seeResponseCodeIs(403);
        $I->dontSeeRecord(\backend\modules\rbac\models\RbacAuthAssignment::class, [
            'item_name' => 'administrator',
            'user_id' => self::MANAGER_ID,
        ]);
    }

    public function moduleFilterDeniesManagerWithoutGlobalRules(FunctionalTester $I)
    {
        Yii::$app->detachBehavior('globalAccess');
        $I->amLoggedInAs(self::MANAGER_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(403);
        }
    }

    public function moduleFilterAllowsAdministratorWithoutGlobalRules(FunctionalTester $I)
    {
        Yii::$app->detachBehavior('globalAccess');
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);

        $I->amOnRoute('/rbac/rbac-auth-assignment/index');
        $I->seeResponseCodeIs(200);
    }

    public function administratorCanOpenRbacRoutes(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);

        foreach (self::INDEX_ROUTES as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(200);
        }
    }

    public function menuHidesRbacEntryFromManager(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->dontSeeElement('a[href*="rbac-auth-assignment"]');
    }

    public function menuShowsRbacEntryToAdministrator(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('a[href*="rbac-auth-assignment"]');
    }
}
