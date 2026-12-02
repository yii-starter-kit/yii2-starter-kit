<?php

namespace tests\frontend\functional;

use common\models\FileStorageItem;
use PHPUnit\Framework\Assert;
use tests\frontend\FunctionalTester;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\helpers\FileHelper;

/**
 * Checks the allow-list and CSRF settings of the frontend avatar upload action.
 */
class AvatarUploadCest
{
    private const USER_ID = 3;

    /** @var string[] files under the storage source directory before the test */
    private $filesBefore = [];

    /** @var string[] directories under the storage source directory before the test */
    private $dirsBefore = [];

    /** @var string|null content of the storage directory index file before the test */
    private $dirIndexBefore;

    /** @var int highest file_storage_item id before the test */
    private $maxItemId = 0;

    public function _before(FunctionalTester $I)
    {
        $this->filesBefore = $this->listStoredFiles();
        $this->dirsBefore = $this->listStoredDirs();
        $this->dirIndexBefore = is_file($this->dirIndexPath()) ? file_get_contents($this->dirIndexPath()) : null;
        $this->maxItemId = (int) FileStorageItem::find()->max('id');
        $I->amLoggedInAs(self::USER_ID);
    }

    public function _after(FunctionalTester $I)
    {
        foreach (array_diff($this->listStoredFiles(), $this->filesBefore) as $file) {
            @unlink($file);
        }
        foreach (array_reverse(array_diff($this->listStoredDirs(), $this->dirsBefore)) as $dir) {
            @rmdir($dir);
        }
        // The directory index file is written by the storage on every save.
        if ($this->dirIndexBefore === null) {
            @unlink($this->dirIndexPath());
        } else {
            file_put_contents($this->dirIndexPath(), $this->dirIndexBefore);
        }
        FileStorageItem::deleteAll(['>', 'id', $this->maxItemId]);
    }

    public function rejectsScriptFiles(FunctionalTester $I)
    {
        foreach (['shell.php', 'shell.phtml', 'shell.phar'] as $name) {
            $this->post($I, $name, '<?php echo 1;', 'application/octet-stream');
            $this->assertRejected($this->lastResult($I), "avatar upload accepted $name");
            $this->assertNothingStored();
        }
    }

    public function rejectsScriptContentNamedAsImage(FunctionalTester $I)
    {
        $this->post($I, 'x.png', '<?php echo 1;', 'image/png');
        $this->assertRejected($this->lastResult($I), 'avatar upload accepted x.png');
        $this->assertNothingStored();
    }

    public function acceptsRealImage(FunctionalTester $I)
    {
        $this->post($I, 'pixel.png', $this->pngContent(), 'image/png');

        $result = $this->lastResult($I);
        Assert::assertEmpty($result['error'] ?? null, 'avatar upload rejected a png');
        Assert::assertNotEmpty($result['path'] ?? null);
        Assert::assertFileExists($this->sourceDir() . '/' . $result['path']);
        $I->seeRecord(FileStorageItem::class, ['path' => $result['path']]);
    }

    public function uploadActionChecksCsrfAndHasRules(FunctionalTester $I)
    {
        // CSRF validation is switched off in the functional config; turn it on to see whether
        // creating the action turns it off again.
        Yii::$app->request->enableCsrfValidation = true;
        [$controller] = Yii::$app->createController('user/default');
        $action = $controller->createAction('avatar-upload');
        Assert::assertInstanceOf(UploadAction::class, $action);

        Assert::assertFalse($action->disableCsrf, 'avatar-upload must not disable CSRF');
        Assert::assertTrue(Yii::$app->request->enableCsrfValidation, 'avatar-upload turned CSRF validation off');
        Assert::assertNotEmpty($action->validationRules, 'avatar-upload has no validation rules');

        Yii::$app->request->enableCsrfValidation = false;
    }

    protected function post(FunctionalTester $I, string $name, string $content, string $type): void
    {
        $file = $I->makeUploadFile($name, $content, $type);
        $I->sendMultipartPost('/user/default/avatar-upload', [], ['file' => $file]);
    }

    /**
     * @return array the single file entry returned by the upload action
     */
    protected function lastResult(FunctionalTester $I): array
    {
        $data = json_decode($I->grabPageSource(), true);
        Assert::assertIsArray($data, 'the response is not JSON');
        Assert::assertArrayHasKey('files', $data);

        return $data['files'][0];
    }

    /**
     * The action must report a validation message, not only a failed transfer.
     */
    protected function assertRejected(array $result, string $message): void
    {
        Assert::assertTrue($result['error'] ?? false, $message);
        Assert::assertIsString($result['errors'] ?? null, $message . ' (no validation message)');
        Assert::assertNotSame('', $result['errors'], $message);
    }

    protected function assertNothingStored(): void
    {
        Assert::assertSame([], array_values(array_diff($this->listStoredFiles(), $this->filesBefore)));
        Assert::assertSame(0, (int) FileStorageItem::find()->where(['>', 'id', $this->maxItemId])->count());
    }

    protected function sourceDir(): string
    {
        return Yii::getAlias('@storage/web/source');
    }

    protected function dirIndexPath(): string
    {
        return $this->sourceDir() . '/.dirindex';
    }

    /**
     * @return string[]
     */
    protected function listStoredDirs(): array
    {
        $dir = $this->sourceDir();

        return is_dir($dir) ? FileHelper::findDirectories($dir) : [];
    }

    /**
     * @return string[]
     */
    protected function listStoredFiles(): array
    {
        $dir = $this->sourceDir();
        if (!is_dir($dir)) {
            return [];
        }

        return FileHelper::findFiles($dir);
    }

    protected function pngContent(): string
    {
        $image = imagecreatetruecolor(1, 1);
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }
}
