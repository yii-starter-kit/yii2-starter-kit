<?php

namespace tests\frontend;

use common\models\Article;
use Yii;

/**
 * Checks that attachment downloads only serve attachments of published articles.
 */
class AttachmentDownloadCest
{
    private const DRAFT_ARTICLE_ID = 900001;
    private const DRAFT_ATTACHMENT_ID = 900001;
    private const FUTURE_ATTACHMENT_ID = 900002;
    private const PUBLISHED_ATTACHMENT_ID = 900003;
    private const STORED_FILE = 'attachment-download-test.txt';
    private const STORED_CONTENT = 'attachment download test content';

    /** @var string|null content of the storage directory index file before the test */
    private $dirIndexBefore;

    public function _before(FunctionalTester $I)
    {
        $this->deleteRows();
        $this->dirIndexBefore = is_file($this->dirIndexPath())
            ? file_get_contents($this->dirIndexPath())
            : null;

        Yii::$app->fileStorage->getFilesystem()->write(self::STORED_FILE, self::STORED_CONTENT);

        $now = time();
        Yii::$app->db->createCommand()->insert('{{%article}}', [
            'id' => self::DRAFT_ARTICLE_ID,
            'slug' => 'attachment-download-draft',
            'title' => 'Attachment Download Draft',
            'body' => 'Draft article body',
            'category_id' => 1,
            'status' => Article::STATUS_DRAFT,
            'created_by' => 1,
            'updated_by' => 1,
            'published_at' => $now - 10,
            'created_at' => $now - 10,
            'updated_at' => $now - 10,
        ])->execute();

        Yii::$app->db->createCommand()->batchInsert(
            '{{%article_attachment}}',
            ['id', 'article_id', 'path', 'name', 'base_url', 'size'],
            [
                [self::DRAFT_ATTACHMENT_ID, self::DRAFT_ARTICLE_ID, self::STORED_FILE, 'Draft File', 'http://example.org', 1024],
                // Article 2 is published in the future, so it is not public yet.
                [self::FUTURE_ATTACHMENT_ID, 2, self::STORED_FILE, 'Future File', 'http://example.org', 1024],
                // Article 1 is published and its attachment file exists.
                [self::PUBLISHED_ATTACHMENT_ID, 1, self::STORED_FILE, 'Published File', 'http://example.org', 1024],
            ]
        )->execute();
    }

    public function _after(FunctionalTester $I)
    {
        $this->deleteRows();

        $filesystem = Yii::$app->fileStorage->getFilesystem();
        if ($filesystem->fileExists(self::STORED_FILE)) {
            $filesystem->delete(self::STORED_FILE);
        }

        if ($this->dirIndexBefore === null) {
            @unlink($this->dirIndexPath());
        } else {
            file_put_contents($this->dirIndexPath(), $this->dirIndexBefore);
        }
    }

    public function testDraftArticleAttachmentIsNotFound(FunctionalTester $I)
    {
        $I->amOnPage('/article/attachment-download?id=' . self::DRAFT_ATTACHMENT_ID);
        $I->seeResponseCodeIs(404);
        $I->dontSee(self::STORED_CONTENT);
    }

    public function testFutureArticleAttachmentIsNotFound(FunctionalTester $I)
    {
        $I->amOnPage('/article/attachment-download?id=' . self::FUTURE_ATTACHMENT_ID);
        $I->seeResponseCodeIs(404);
        $I->dontSee(self::STORED_CONTENT);
    }

    public function testPublishedArticleAttachmentIsServed(FunctionalTester $I)
    {
        $I->amOnPage('/article/attachment-download?id=' . self::PUBLISHED_ATTACHMENT_ID);
        $I->seeResponseCodeIs(200);
        $I->see(self::STORED_CONTENT);
    }

    public function testUnknownAttachmentIsNotFound(FunctionalTester $I)
    {
        $I->amOnPage('/article/attachment-download?id=999999');
        $I->seeResponseCodeIs(404);
    }

    protected function deleteRows()
    {
        Yii::$app->db->createCommand()->delete('{{%article_attachment}}', [
            'id' => [
                self::DRAFT_ATTACHMENT_ID,
                self::FUTURE_ATTACHMENT_ID,
                self::PUBLISHED_ATTACHMENT_ID,
            ],
        ])->execute();
        Yii::$app->db->createCommand()->delete('{{%article}}', [
            'id' => self::DRAFT_ARTICLE_ID,
        ])->execute();
    }

    protected function dirIndexPath(): string
    {
        return Yii::getAlias('@storage/web/source') . '/.dirindex';
    }
}
