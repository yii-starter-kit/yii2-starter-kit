<?php

namespace tests\common\_support;

use Codeception\Module;
use yii\web\UploadedFile;

/**
 * Sends multipart POST requests with uploaded files from functional tests.
 */
class UploadHelper extends Module
{
    /**
     * @var string[] temp files created by makeUploadFile()
     */
    private $tempFiles = [];

    /**
     * Sends a multipart POST request through the Yii2 module.
     *
     * @param string $uri
     * @param array $params form fields
     * @param array $files file arrays built by makeUploadFile(), keyed by field name
     */
    public function sendMultipartPost(string $uri, array $params, array $files): void
    {
        // The Yii2 connector keeps the application between requests, so drop cached instances.
        UploadedFile::reset();
        $this->getModule('Yii2')->_request('POST', $uri, $params, $files);
        UploadedFile::reset();
    }

    /**
     * Writes a temp file and returns the array BrowserKit expects for a file field.
     *
     * @param string $name client file name
     * @param string $content file content
     * @param string $type client MIME type
     * @return array{name: string, type: string, tmp_name: string, size: int, error: int}
     */
    public function makeUploadFile(string $name, string $content, string $type = 'application/octet-stream'): array
    {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return [
            'name' => $name,
            'type' => $type,
            'tmp_name' => $path,
            'size' => strlen($content),
            'error' => UPLOAD_ERR_OK,
        ];
    }

    public function _after(\Codeception\TestInterface $test)
    {
        foreach ($this->tempFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        $this->tempFiles = [];
    }
}
