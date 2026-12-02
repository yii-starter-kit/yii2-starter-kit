<?php

namespace tests\common\_support;

use Codeception\Exception\ModuleException;
use Codeception\Module;
use Codeception\Module\Yii2;
use yii\base\Event;
use yii\web\Controller;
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
        // The connector passes $_FILES through http_build_query()/parse_str(), so `size` and
        // `error` arrive as strings, and UploadedFile compares `error` strictly with UPLOAD_ERR_OK.
        // Restore the integer types before the action runs.
        $restoreTypes = static function () {
            $_FILES = self::castFileInfo($_FILES);
            UploadedFile::reset();
        };
        Event::on(Controller::class, Controller::EVENT_BEFORE_ACTION, $restoreTypes);
        // The Yii2 connector keeps the application between requests, so drop cached instances.
        UploadedFile::reset();
        try {
            $module = $this->getModule('Yii2');
            if (!$module instanceof Yii2) {
                throw new ModuleException($module, 'The Yii2 module is required to send the request');
            }
            $module->_request('POST', $uri, $params, $files);
        } finally {
            Event::off(Controller::class, Controller::EVENT_BEFORE_ACTION, $restoreTypes);
            UploadedFile::reset();
        }
    }

    /**
     * Casts `size` and `error` entries back to integers, including nested (multiple) uploads.
     */
    private static function castFileInfo(array $files): array
    {
        foreach ($files as $key => $value) {
            if (is_array($value)) {
                $files[$key] = self::castFileInfo($value);
            } elseif (($key === 'size' || $key === 'error') && is_numeric($value)) {
                $files[$key] = (int) $value;
            }
        }

        return $files;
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
