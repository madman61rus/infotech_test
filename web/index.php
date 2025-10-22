<?php

// comment out the following two lines when deployed to production
require __DIR__ . '/../vendor/autoload.php';

// Load environment variables from .env if present
if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

defined('YII_DEBUG') or define('YII_DEBUG', filter_var(getenv('YII_DEBUG') !== false ? getenv('YII_DEBUG') : 'true', FILTER_VALIDATE_BOOLEAN));
defined('YII_ENV') or define('YII_ENV', getenv('YII_ENV') ?: 'dev');

require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
