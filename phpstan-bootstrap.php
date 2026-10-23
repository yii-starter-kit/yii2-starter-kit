<?php

/**
 * PHPStan bootstrap.
 *
 * Loads the Composer autoloader (which now maps the application namespaces, see
 * `composer.json` `autoload.psr-4`) and the IDE autocompletion stubs so that
 * `Yii::$app`, `Yii::$app->keyStorage`, `urlManager*`, `glide` and `commandBus`
 * resolve for the analyser.
 *
 * Do not require `vendor/yiisoft/yii2/Yii.php` here: `autocompletion.php`
 * declares a `Yii` class of its own and requiring both would be a fatal
 * "Cannot declare class Yii" error. `autocompletion.php` extends
 * `yii\BaseYii`, which is resolved through the Composer autoloader.
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/autocompletion.php';
