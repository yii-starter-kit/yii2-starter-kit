<?php

namespace tests\backend;

use common\models\FileStorageItem;
use PHPUnit\Framework\Assert;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\helpers\FileHelper;

/**
 * Checks the allow-lists and CSRF settings of the storage upload actions.
 */
class StorageUploadCest
{
    private const ADMIN_ID = 1;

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
        $I->amLoggedInAs(self::ADMIN_ID);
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

    /**
     * @return string[][]
     */
    protected function scriptNames(): array
    {
        return [['shell.php'], ['shell.phtml'], ['shell.phar']];
    }

    public function uploadRejectsScriptFiles(FunctionalTester $I)
    {
        foreach (['upload', 'upload-image', 'upload-imperavi'] as $action) {
            foreach ($this->scriptNames() as [$name]) {
                $this->post($I, $action, $name, '<?php echo 1;', 'application/octet-stream');
                $this->assertRejected($this->lastResult($I, $action), "$action accepted $name");
                $this->assertNothingStored($I);
            }
        }
    }

    public function imageActionsRejectScriptContentNamedAsImage(FunctionalTester $I)
    {
        foreach (['upload-image', 'upload-imperavi'] as $action) {
            $this->post($I, $action, 'x.png', '<?php echo 1;', 'image/png');
            $this->assertRejected($this->lastResult($I, $action), "$action accepted x.png");
            $this->assertNothingStored($I);
        }
    }

    public function imageActionsRejectNonImages(FunctionalTester $I)
    {
        foreach (['upload-image', 'upload-imperavi'] as $action) {
            $this->post($I, $action, 'report.pdf', "%PDF-1.4\n", 'application/pdf');
            $this->assertRejected($this->lastResult($I, $action), "$action accepted a pdf");
            $this->assertNothingStored($I);
        }
    }

    public function imageActionsAcceptImages(FunctionalTester $I)
    {
        foreach (['upload-image', 'upload-imperavi'] as $action) {
            $this->post($I, $action, 'pixel.png', $this->pngContent(), 'image/png');
            $result = $this->lastResult($I, $action);
            Assert::assertEmpty($result['error'] ?? null, "$action rejected a png");
            Assert::assertNotEmpty($result['path'] ?? null);
            Assert::assertFileExists($this->sourceDir() . '/' . $result['path']);
            $I->seeRecord(FileStorageItem::class, ['path' => $result['path']]);
        }
    }

    public function uploadAcceptsDocuments(FunctionalTester $I)
    {
        $this->post($I, 'upload', 'report.pdf', "%PDF-1.4\n%test\n", 'application/pdf');
        $result = $this->lastResult($I, 'upload');
        Assert::assertEmpty($result['error'] ?? null, 'upload rejected a pdf');
        Assert::assertNotEmpty($result['path'] ?? null);
        Assert::assertFileExists($this->sourceDir() . '/' . $result['path']);
        $I->seeRecord(FileStorageItem::class, ['path' => $result['path']]);
    }

    public function uploadActionsCheckCsrfAndHaveRules(FunctionalTester $I)
    {
        foreach (['upload', 'upload-image', 'upload-imperavi'] as $id) {
            // CSRF validation is switched off in the functional config; turn it on to see
            // whether creating the action turns it off again.
            Yii::$app->request->enableCsrfValidation = true;
            [$controller] = Yii::$app->createController('file/storage');
            $action = $controller->createAction($id);
            Assert::assertInstanceOf(UploadAction::class, $action);

            Assert::assertFalse($action->disableCsrf, "$id must not disable CSRF");
            Assert::assertTrue(Yii::$app->request->enableCsrfValidation, "$id turned CSRF validation off");
            Assert::assertNotEmpty($action->validationRules, "$id has no validation rules");
        }
        Yii::$app->request->enableCsrfValidation = false;
    }

    protected function post(FunctionalTester $I, string $action, string $name, string $content, string $type): void
    {
        $file = $I->makeUploadFile($name, $content, $type);
        $I->sendMultipartPost('/file/storage/' . $action, [], ['file' => $file]);
    }

    /**
     * @return array decoded JSON of the last response; the multi-file actions wrap it in `files`,
     *               the single-file action returns a list with one entry
     */
    protected function lastResult(FunctionalTester $I, string $action): array
    {
        $data = json_decode($I->grabPageSource(), true);
        Assert::assertIsArray($data, 'the response is not JSON');
        if ($action === 'upload-imperavi') {
            return $data[0];
        }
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

    protected function assertNothingStored(FunctionalTester $I): void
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
