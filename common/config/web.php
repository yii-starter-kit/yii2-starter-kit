<?php
$config = [
    'components' => [
        'assetManager' => [
            'class' => yii\web\AssetManager::class,
            // env() returns strings, so "false" would be truthy here.
            'linkAssets' => filter_var(env('LINK_ASSETS', false), FILTER_VALIDATE_BOOLEAN),
            'appendTimestamp' => YII_ENV_DEV
        ]
    ],
    'as locale' => [
        'class' => common\behaviors\LocaleBehavior::class,
        'enablePreferredLanguage' => true
    ],
    'container' => [
        'definitions' => [
           \yii\widgets\LinkPager::class => \yii\bootstrap4\LinkPager::class,
        ],
    ],
];

// IPs, `*` prefixes and CIDR ranges allowed to open Gii and the debug toolbar.
// A variable that is set but empty allows nobody.
$debugAllowedIps = array_values(array_filter(
    array_map('trim', explode(',', (string) env('DEBUG_ALLOWED_IPS', '127.0.0.1,::1,10.*,172.16.0.0/12,192.168.*'))),
    static fn ($ip) => $ip !== ''
));

if (YII_DEBUG) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => yii\debug\Module::class,
        'allowedIPs' => $debugAllowedIps,
    ];
}

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'allowedIPs' => $debugAllowedIps,
    ];
}


return $config;
