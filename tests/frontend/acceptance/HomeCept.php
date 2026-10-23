<?php

use tests\frontend\AcceptanceTester;

/** @var Codeception\Scenario $scenario */

$I = new AcceptanceTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnPage(Yii::$app->homeUrl);
$I->see('Yii2 Starter Kit');
$I->seeLink('About');
$I->click('About');
$I->seeInCurrentUrl('/page/about');
