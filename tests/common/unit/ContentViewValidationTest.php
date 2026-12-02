<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Article;
use common\models\Page;

/**
 * Checks that the `view` attribute only accepts a bare view name.
 */
class ContentViewValidationTest extends Unit
{
    /**
     * Values that must not be accepted as a view.
     *
     * @return array
     */
    public static function invalidViews()
    {
        return [
            ['@base/.env'],
            ['../x'],
            ['a/b'],
            ['x.php'],
            ["view\n"],
        ];
    }

    /**
     * @dataProvider invalidViews
     */
    public function testArticleRejectsInvalidView($view)
    {
        $model = new Article();
        $model->view = $view;

        $this->assertFalse($model->validate(['view']));
        $this->assertArrayHasKey('view', $model->getErrors());
    }

    /**
     * @dataProvider invalidViews
     */
    public function testPageRejectsInvalidView($view)
    {
        $model = new Page();
        $model->view = $view;

        $this->assertFalse($model->validate(['view']));
        $this->assertArrayHasKey('view', $model->getErrors());
    }

    public function testArticleAcceptsValidView()
    {
        $model = new Article();
        $model->view = 'view';

        $this->assertTrue($model->validate(['view']));
    }

    public function testPageAcceptsValidView()
    {
        $model = new Page();
        $model->view = 'view';

        $this->assertTrue($model->validate(['view']));
    }

    public function testArticleAcceptsEmptyView()
    {
        $model = new Article();
        $model->view = '';

        $this->assertTrue($model->validate(['view']));
    }

    public function testPageAcceptsEmptyView()
    {
        $model = new Page();
        $model->view = '';

        $this->assertTrue($model->validate(['view']));
    }
}
