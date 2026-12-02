<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\validators\UploadRules;
use yii\base\DynamicModel;
use yii\web\UploadedFile;

class UploadRulesTest extends Unit
{
    /**
     * @var string[]
     */
    private $tempFiles = [];

    protected function _after()
    {
        foreach ($this->tempFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        $this->tempFiles = [];
    }

    public function testImagesAcceptsRealPng()
    {
        $file = $this->makeFile('photo.png', $this->pngBytes(), 'image/png');
        $this->assertTrue($this->validate($file, UploadRules::images()));
    }

    /**
     * @dataProvider executableNameProvider
     */
    public function testBothRuleSetsRejectScriptFiles(string $name)
    {
        $file = $this->makeFile($name, '<?php echo 1;', 'application/octet-stream');
        $this->assertFalse($this->validate($file, UploadRules::images()));
        $this->assertFalse($this->validate($file, UploadRules::attachments()));
    }

    public static function executableNameProvider(): array
    {
        return [
            ['shell.php'],
            ['shell.phtml'],
            ['shell.phar'],
        ];
    }

    public function testImagesRejectsScriptContentWithImageName()
    {
        $file = $this->makeFile('x.png', '<?php echo 1;', 'image/png');
        $this->assertFalse($this->validate($file, UploadRules::images()));
    }

    public function testAttachmentsAcceptsPdf()
    {
        $file = $this->makeFile('report.pdf', "%PDF-1.4\n%%EOF\n", 'application/pdf');
        $this->assertTrue($this->validate($file, UploadRules::attachments()));
    }

    /**
     * @dataProvider executableNameCheckProvider
     */
    public function testIsExecutableName(string $name, bool $expected)
    {
        $this->assertSame($expected, UploadRules::isExecutableName($name));
    }

    public static function executableNameCheckProvider(): array
    {
        return [
            ['a.php', true],
            ['a.PHP', true],
            ['a.php.png', true],
            ['.htaccess', true],
            ['.user.ini', true],
            ['a.png', false],
            ['report.pdf', false],
        ];
    }

    private function validate(UploadedFile $file, array $rules): bool
    {
        return !DynamicModel::validateData(['file' => $file], $rules)->hasErrors();
    }

    private function makeFile(string $name, string $content, string $type): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return new UploadedFile([
            'name' => $name,
            'tempName' => $path,
            'type' => $type,
            'size' => strlen($content),
            'error' => UPLOAD_ERR_OK,
        ]);
    }

    private function pngBytes(): string
    {
        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imagepng($image);
        return (string)ob_get_clean();
    }
}
