<?php

use tests\frontend\FunctionalTester;

/** @var Codeception\Scenario $scenario */

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnPage(Yii::$app->homeUrl);
$I->see('Yii2 Starter Kit');
$I->seeLink('About');
$I->click('About');
$I->see('Lorem ipsum');
