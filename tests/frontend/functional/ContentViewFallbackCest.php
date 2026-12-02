<?php

namespace tests\frontend;

use Yii;

/**
 * Checks that a stored invalid `view` value falls back to the default template.
 */
class ContentViewFallbackCest
{
    private const ARTICLE_SLUG = 'view-fallback-article';
    private const PAGE_SLUG = 'view-fallback-page';
    private const ARTICLE_NEWLINE_SLUG = 'view-fallback-article-newline';
    private const PAGE_NEWLINE_SLUG = 'view-fallback-page-newline';

    public function _before(FunctionalTester $I)
    {
        $this->deleteRows();

        $now = time();
        Yii::$app->db->createCommand()->insert('{{%article}}', [
            'slug' => self::ARTICLE_SLUG,
            'title' => 'Fallback Article Title',
            'body' => 'Fallback article body',
            'view' => '@base/.env',
            'category_id' => 1,
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'published_at' => $now - 10,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();

        Yii::$app->db->createCommand()->insert('{{%page}}', [
            'slug' => self::PAGE_SLUG,
            'title' => 'Fallback Page Title',
            'body' => 'Fallback page body',
            'view' => '@base/.env',
            'status' => 1,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();

        Yii::$app->db->createCommand()->insert('{{%article}}', [
            'slug' => self::ARTICLE_NEWLINE_SLUG,
            'title' => 'Fallback Newline Article Title',
            'body' => 'Fallback article body',
            'view' => "view\n",
            'category_id' => 1,
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'published_at' => $now - 10,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();

        Yii::$app->db->createCommand()->insert('{{%page}}', [
            'slug' => self::PAGE_NEWLINE_SLUG,
            'title' => 'Fallback Newline Page Title',
            'body' => 'Fallback page body',
            'view' => "view\n",
            'status' => 1,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();
    }

    public function _after(FunctionalTester $I)
    {
        $this->deleteRows();
    }

    protected function deleteRows()
    {
        Yii::$app->db->createCommand()->delete('{{%article}}', ['slug' => self::ARTICLE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%page}}', ['slug' => self::PAGE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%article}}', ['slug' => self::ARTICLE_NEWLINE_SLUG])->execute();
        Yii::$app->db->createCommand()->delete('{{%page}}', ['slug' => self::PAGE_NEWLINE_SLUG])->execute();
    }

    public function testArticleFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/article/' . self::ARTICLE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Article Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testPageFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/page/' . self::PAGE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Page Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testArticleWithTrailingNewlineFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/article/' . self::ARTICLE_NEWLINE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Newline Article Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }

    public function testPageWithTrailingNewlineFallsBackToDefaultView(FunctionalTester $I)
    {
        $I->amOnPage('/page/' . self::PAGE_NEWLINE_SLUG);
        $I->seeResponseCodeIs(200);
        $I->see('Fallback Newline Page Title', 'h1');
        $I->dontSee('DB_PASSWORD');
        $I->dontSee('COOKIE_VALIDATION_KEY');
    }
}
