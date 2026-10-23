<?php

use common\helpers\Env;

// Path aliases.
Yii::setAlias('@base', dirname(__DIR__, 2) . '/');
Yii::setAlias('@common', dirname(__DIR__, 2) . '/common');
Yii::setAlias('@api', dirname(__DIR__, 2) . '/api');
Yii::setAlias('@frontend', dirname(__DIR__, 2) . '/frontend');
Yii::setAlias('@backend', dirname(__DIR__, 2) . '/backend');
Yii::setAlias('@console', dirname(__DIR__, 2) . '/console');
Yii::setAlias('@storage', dirname(__DIR__, 2) . '/storage');
Yii::setAlias('@tests', dirname(__DIR__, 2) . '/tests');

// URL aliases.
Yii::setAlias('@apiUrl', Env::string('API_HOST_INFO') . Env::string('API_BASE_URL'));
Yii::setAlias('@frontendUrl', Env::string('FRONTEND_HOST_INFO') . Env::string('FRONTEND_BASE_URL'));
Yii::setAlias('@backendUrl', Env::string('BACKEND_HOST_INFO') . Env::string('BACKEND_BASE_URL'));
Yii::setAlias('@storageUrl', Env::string('STORAGE_HOST_INFO') . Env::string('STORAGE_BASE_URL'));
