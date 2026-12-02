<?php

namespace tests\backend\unit;

use backend\modules\file\controllers\ManagerController;
use Codeception\Test\Unit;
use common\validators\UploadRules;
use Yii;
use yii\helpers\FileHelper;

class FileManagerConnectorTest extends Unit
{
    /**
     * @var string
     */
    private $tempRoot;

    /**
     * @var array
     */
    private $options;

    /**
     * Volume ids depend on how many connectors were created, so one instance serves a whole test.
     *
     * @var \elFinder|null
     */
    private $elfinder;

    /**
     * @var string[]
     */
    private $tempFiles = [];

    protected function _before()
    {
        if (Yii::getAlias('@storageUrl', false) === false) {
            Yii::setAlias('@storageUrl', 'http://storage.test');
        }

        $this->options = $this->connectorOptions();
        $this->tempRoot = sys_get_temp_dir() . '/file-manager-' . uniqid('', true);
        FileHelper::createDirectory($this->tempRoot);
        file_put_contents($this->tempRoot . '/.htaccess', 'Options -Indexes');
        file_put_contents($this->tempRoot . '/old.txt', 'old');

        $this->options['roots'][0]['path'] = $this->tempRoot;
        $this->options['roots'][0]['URL'] = 'http://storage.test/source';
    }

    protected function _after()
    {
        if ($this->tempRoot !== null && is_dir($this->tempRoot)) {
            FileHelper::removeDirectory($this->tempRoot);
        }
        $this->tempRoot = null;
        $this->elfinder = null;
        foreach ($this->tempFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        $this->tempFiles = [];
        unset($GLOBALS['elFinderTempFiles']);
    }

    public function testRootIsTheSourceDirectory()
    {
        $options = $this->connectorOptions();
        $root = $options['roots'][0];

        $this->assertSame(Yii::getAlias('@storage/web/source'), $root['path']);
        $this->assertSame(Yii::getAlias('@storageUrl') . '/source', $root['URL']);
        $this->assertNotSame(Yii::getAlias('@storage/web'), $root['path']);
        $this->assertSame(['all'], $root['uploadDeny']);
        $this->assertSame(UploadRules::ATTACHMENT_MIME_TYPES, $root['uploadAllow']);
        $this->assertContains('extract', $root['disabled']);
        $this->assertContains('netmount', $root['disabled']);
    }

    public function testOpenListsFilesWithoutDotFiles()
    {
        $result = $this->exec('open', ['init' => 1, 'tree' => 1, 'target' => '']);

        $this->assertArrayNotHasKey('error', $result);
        $names = array_column($result['files'], 'name');
        $this->assertContains('old.txt', $names);
        $this->assertNotContains('.htaccess', $names);
    }

    public function testMkfileAcceptsPlainNameOnly()
    {
        $target = $this->rootHash();

        $result = $this->exec('mkfile', ['target' => $target, 'name' => 'notes.txt']);
        $this->assertArrayNotHasKey('error', $result, json_encode($result));
        $this->assertFileExists($this->tempRoot . '/notes.txt');

        foreach (['x.php', 'x.PHP', 'x.php.png', 'x.phtml', '.gitignore', '.user.ini'] as $name) {
            $result = $this->exec('mkfile', ['target' => $target, 'name' => $name]);
            $this->assertArrayHasKey('error', $result, $name);
            $this->assertFileDoesNotExist($this->tempRoot . '/' . $name);
        }
    }

    public function testRenameToExecutableNameIsRefused()
    {
        foreach (['x.php', 'x.php.png', '.htaccess'] as $name) {
            $hash = $this->hashOf('old.txt');
            $result = $this->exec('rename', ['target' => $hash, 'name' => $name]);
            $this->assertArrayHasKey('error', $result, $name);
            $this->assertFileExists($this->tempRoot . '/old.txt');
            $this->assertSame('old', file_get_contents($this->tempRoot . '/old.txt'));
            $this->assertFileDoesNotExist($this->tempRoot . '/x.php');
            $this->assertFileDoesNotExist($this->tempRoot . '/x.php.png');
            $this->assertSame('Options -Indexes', file_get_contents($this->tempRoot . '/.htaccess'));
        }
    }

    public function testExtractIsRefused()
    {
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($this->tempRoot . '/bundle.zip', \ZipArchive::CREATE) === true);
        $zip->addFromString('inside.txt', 'inside');
        $zip->close();

        $result = $this->exec('extract', ['target' => $this->hashOf('bundle.zip')]);

        $this->assertArrayHasKey('error', $result);
        $this->assertSame(\elFinder::ERROR_EXTRACT, $result['error'][0]);
        $this->assertContains(\elFinder::ERROR_PERM_DENIED, (array)$result['error'][2]);
        $this->assertArrayNotHasKey('added', $result);
        $this->assertFileDoesNotExist($this->tempRoot . '/inside.txt');
    }

    public function testOpenReportsExtractAsDisabled()
    {
        $result = $this->exec('open', ['init' => 1, 'tree' => 1, 'target' => '']);

        $this->assertContains('extract', $result['options']['disabled']);
        $this->assertContains('netmount', $result['options']['disabled']);
    }

    public function testNetmountMountsNothing()
    {
        $result = $this->exec('netmount', [
            'protocol' => 'ftp',
            'host' => 'ftp.invalid',
            'path' => '/',
            'port' => '',
            'user' => '',
            'pass' => '',
            'alias' => '',
            'options' => [],
        ]);

        $this->assertArrayHasKey('error', $result);
        $this->assertSame(\elFinder::ERROR_NETMOUNT, $result['error'][0]);
        $this->assertContains(\elFinder::ERROR_NETMOUNT_NO_DRIVER, (array)$result['error'][2]);
        $this->assertArrayNotHasKey('added', $result);
    }

    public function testUploadAcceptsAttachmentsOnly()
    {
        $target = $this->rootHash();

        $php = $this->uploadFile('shell.php', "<?php echo 1;\n", 'text/x-php');
        $result = $this->exec('upload', ['target' => $target, 'FILES' => ['upload' => $php]]);
        $this->assertNotEmpty($result['warning'] ?? $result['error'] ?? null);
        $this->assertFileDoesNotExist($this->tempRoot . '/shell.php');

        $disguised = $this->uploadFile('image.png', "<?php echo 1;\n", 'image/png');
        $this->exec('upload', ['target' => $target, 'FILES' => ['upload' => $disguised]]);
        $this->assertFileDoesNotExist($this->tempRoot . '/image.png');

        $pdf = $this->uploadFile('report.pdf', "%PDF-1.4\n1 0 obj\n<< >>\nendobj\ntrailer\n<< >>\n%%EOF\n", 'application/pdf');
        $result = $this->exec('upload', ['target' => $target, 'FILES' => ['upload' => $pdf]]);
        $this->assertArrayNotHasKey('error', $result, json_encode($result));
        $this->assertFileExists($this->tempRoot . '/report.pdf');
    }

    private function connectorOptions(): array
    {
        return (new ManagerController('manager', Yii::$app))->connectorOptions();
    }

    private function exec(string $command, array $args): array
    {
        if ($this->elfinder === null) {
            $this->elfinder = new \elFinder($this->options);
        }

        return $this->elfinder->exec($command, $args);
    }

    private function rootHash(): string
    {
        $result = $this->exec('open', ['init' => 1, 'tree' => 1, 'target' => '']);

        return $result['cwd']['hash'];
    }

    private function hashOf(string $name): string
    {
        $result = $this->exec('open', ['init' => 1, 'tree' => 1, 'target' => '']);
        foreach ($result['files'] as $file) {
            if ($file['name'] === $name) {
                return $file['hash'];
            }
        }
        $this->fail('File not listed: ' . $name);
    }

    /**
     * Writes a temp file outside the root and returns it in the `$_FILES` multi-file shape.
     */
    private function uploadFile(string $name, string $content, string $type): array
    {
        $tmp = tempnam(sys_get_temp_dir(), 'upl');
        $this->tempFiles[] = $tmp;
        file_put_contents($tmp, $content);

        return [
            'name' => [$name],
            'type' => [$type],
            'tmp_name' => [$tmp],
            'error' => [UPLOAD_ERR_OK],
            'size' => [strlen($content)],
        ];
    }
}
