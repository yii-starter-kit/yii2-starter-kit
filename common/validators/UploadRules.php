<?php

namespace common\validators;

/**
 * Shared allow-lists and validation rules for uploaded files.
 *
 * The rules are meant for `DynamicModel::validateData(['file' => $file], UploadRules::images())`.
 */
final class UploadRules
{
    public const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public const IMAGE_MIME_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    public const ATTACHMENT_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp', 'txt', 'csv', 'zip',
    ];

    public const ATTACHMENT_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/vnd.oasis.opendocument.presentation',
        'text/plain',
        'text/csv',
        'application/zip',
    ];

    public const EXECUTABLE_EXTENSIONS = [
        'php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'php6', 'php7', 'php8', 'pht', 'phps',
        'shtml', 'htaccess',
    ];

    private function __construct()
    {
    }

    /**
     * Rules for image uploads: extension and MIME type must be on the allow-list and agree.
     *
     * @return array
     */
    public static function images(): array
    {
        return [
            ['file', 'image',
                'extensions' => self::IMAGE_EXTENSIONS,
                'mimeTypes' => self::IMAGE_MIME_TYPES,
                'checkExtensionByMimeType' => true,
            ],
        ];
    }

    /**
     * Rules for attachment uploads: extension allow-list only. The detected MIME type is not
     * compared, because it is unreliable for text and zipped office formats.
     *
     * @return array
     */
    public static function attachments(): array
    {
        return [
            ['file', 'file',
                'extensions' => self::ATTACHMENT_EXTENSIONS,
                'checkExtensionByMimeType' => false,
            ],
        ];
    }

    /**
     * Whether a file name is hidden or has an executable extension in any position after the
     * first segment (`a.php`, `a.php.png`, `.htaccess`).
     *
     * @param string $name
     * @return bool
     */
    public static function isExecutableName(string $name): bool
    {
        $name = basename(str_replace('\\', '/', $name));
        if ($name === '' || $name[0] === '.') {
            return true;
        }
        $segments = array_slice(explode('.', strtolower($name)), 1);
        foreach ($segments as $segment) {
            if (in_array(trim($segment), self::EXECUTABLE_EXTENSIONS, true)) {
                return true;
            }
        }
        return false;
    }
}
