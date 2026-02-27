<?php

// Initialize test DB: run initial migration + seed

$root = dirname(__FILE__) . '/..';

require $root . '/../vendor/yiisoft/yii/framework/yii.php';

$config = require $root . '/config/console-test.php';

Yii::createConsoleApplication($config);

require $root . '/migrations/m000000_000000_init.php';
require $root . '/migrations/m000000_000001_seed_demo_data.php';

// Create schema
$init = new m000000_000000_init();
$init->up();

// Seed data
$seed = new m000000_000001_seed_demo_data();
$seed->up();

echo 'Test DB initialized' . PHP_EOL;

