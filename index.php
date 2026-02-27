<?php
// Entry script for Yii1 web application (Composer-based Yii1 install)

$config = __DIR__ . '/protected/config/main.php';

// Enable YII_DEBUG for easier local development
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', 3);

// Composer autoloader + Yii1 from vendor
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/yiisoft/yii/framework/yii.php';

Yii::createWebApplication($config)->run();

