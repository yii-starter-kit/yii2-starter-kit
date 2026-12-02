<?php

namespace backend\modules\file\controllers;

use alexantr\elfinder\ConnectorAction;
use common\validators\UploadRules;
use Yii;
use yii\web\Controller;

class ManagerController extends Controller
{
    /** @var string */
    public $layout = '//clear';

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'connector' => [
                'class' => ConnectorAction::class,
                'options' => $this->connectorOptions(),
            ]
        ];
    }

    /**
     * elFinder connector options. The file manager sees only `storage/web/source`, accepts only
     * attachment MIME types and refuses executable or hidden file names.
     *
     * @return array
     */
    public function connectorOptions(): array
    {
        return [
            'connectOptions' => [
                'filter'
            ],
            'roots' => [
                [
                    'driver' => 'LocalFileSystem',
                    'path' => Yii::getAlias('@storage/web/source'),
                    // Per-root option: elFinder ignores a top-level `disabledCommands` key.
                    'disabled' => ['extract', 'netmount'],
                    'URL' => Yii::getAlias('@storageUrl') . '/source',
                    'uploadDeny' => ['all'],
                    'uploadAllow' => UploadRules::ATTACHMENT_MIME_TYPES,
                    'uploadOrder' => ['deny', 'allow'],
                    'acceptedName' => static function ($name) {
                        return !UploadRules::isExecutableName((string)$name);
                    },
                    'attributes' => [
                        [
                            // Hide and lock dot-files at any depth.
                            'pattern' => '~(^|/)\.~',
                            'read' => false,
                            'write' => false,
                            'hidden' => true,
                            'locked' => true,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}
