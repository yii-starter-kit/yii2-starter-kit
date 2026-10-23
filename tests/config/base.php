<?php

use common\helpers\Env;

/**
 * Application configuration shared by all applications and test types
 */
return [
    'components' => [
        'db' => [
            'dsn' => Env::string('TEST_DB_DSN'),
            'username' => Env::string('TEST_DB_USERNAME'),
            'password' => Env::string('TEST_DB_PASSWORD')
        ],
        'mailer' => [
            'useFileTransport' => true,
        ],
        'urlManager' => [
            'showScriptName' => true,
        ],
    ],
];
