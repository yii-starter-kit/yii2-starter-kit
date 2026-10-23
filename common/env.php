<?php

// Load application environment from .env file.
//
// Values are read through `common\helpers\Env`, which mirrors the lookup order
// of the global `env` helper this project used to ship: `$_ENV` first, then
// `$_SERVER`, then the default. The Composer autoloader must already be
// required when this file is included (every entry point does so).
$dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Init application constants.
defined('YII_DEBUG') or define('YII_DEBUG', \common\helpers\Env::get('YII_DEBUG'));
defined('YII_ENV') or define('YII_ENV', \common\helpers\Env::get('YII_ENV', 'prod'));
