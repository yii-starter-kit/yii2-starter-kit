<?php

use common\helpers\Env;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
return [
    'id' => 'storage',
    'basePath' => dirname(__DIR__),
    'defaultRoute' => 'glide/index',
    'controllerMap' => [
        'glide' => \YiiStarterKit\glide\controllers\GlideController::class
    ],
    'components' => [
        'urlManager'=>require(__DIR__.'/_urlManager.php'),
        'glide' => [
            'class' => \YiiStarterKit\glide\components\Glide::class,
            'sourcePath' => '@storage/web/source',
            'cachePath' => '@storage/cache',
            'maxImageSize' => Env::int('GLIDE_MAX_IMAGE_SIZE'),
            'signKey' => Env::string('GLIDE_SIGN_KEY')
        ]
    ]
];
