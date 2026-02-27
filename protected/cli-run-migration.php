<?php

// Helper script to force-run initial migration inside Docker

$root = dirname(__FILE__) . '/..';

require $root . '/vendor/yiisoft/yii/framework/yii.php';
$config = require $root . '/protected/config/console.php';

Yii::createConsoleApplication($config);

require $root . '/protected/migrations/m000000_000000_init.php';

$migration = new m000000_000000_init();
$migration->up();

echo 'Done' . PHP_EOL;

