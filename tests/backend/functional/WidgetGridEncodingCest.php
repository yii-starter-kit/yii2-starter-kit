<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;
use Yii;

/**
 * Backend grids and the log detail view encode model text.
 */
class WidgetGridEncodingCest
{
    private const ADMINISTRATOR_ID = 1;

    private const MARKUP = '<img src=x onerror=alert(1)>';
    private const ENCODED_MARKUP = '&lt;img src=x onerror=alert(1)&gt;';

    private const TEXT_KEY = 'encoding-check-text';
    private const MENU_KEY = 'encoding-check-menu';
    private const LOG_CATEGORY = 'encoding-check-log';

    public function _before(FunctionalTester $I)
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $this->deleteRows();
    }

    public function _after(FunctionalTester $I)
    {
        $this->deleteRows();
    }

    public function gridsEncodeModelText(FunctionalTester $I)
    {
        $I->wantTo('see encoded widget titles and keys in the backend grids');

        $db = Yii::$app->db;
        $now = time();

        $db->createCommand()->insert('{{%widget_text}}', [
            'key' => self::TEXT_KEY,
            'title' => self::MARKUP,
            'body' => 'body',
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();

        $db->createCommand()->insert('{{%widget_menu}}', [
            'key' => self::MENU_KEY,
            'title' => self::MARKUP,
            'items' => '[]',
            'status' => 1,
        ])->execute();

        $db->createCommand()->insert('{{%widget_carousel}}', [
            'key' => self::MARKUP,
            'status' => 1,
        ])->execute();

        $I->amOnPage('/widget/text/index');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);

        $I->amOnPage('/widget/menu/index');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);

        $I->amOnPage('/widget/carousel/index');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);
    }

    public function logDetailEncodesMessage(FunctionalTester $I)
    {
        $I->wantTo('see an encoded log message on the backend log detail page');

        $db = Yii::$app->db;
        $db->createCommand()->insert('{{%system_log}}', [
            'level' => 1,
            'category' => self::LOG_CATEGORY,
            'log_time' => time(),
            'prefix' => 'encoding-check',
            'message' => self::MARKUP,
        ])->execute();

        $id = (int)$db->getLastInsertID();

        $I->amOnPage('/system/log/view?id=' . $id);
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);
    }

    private function deleteRows(): void
    {
        $db = Yii::$app->db;

        $db->createCommand()->delete('{{%widget_text}}', ['key' => self::TEXT_KEY])->execute();
        $db->createCommand()->delete('{{%widget_menu}}', ['key' => self::MENU_KEY])->execute();
        $db->createCommand()->delete('{{%widget_carousel}}', ['key' => self::MARKUP])->execute();
        $db->createCommand()->delete('{{%system_log}}', ['category' => self::LOG_CATEGORY])->execute();
    }
}
