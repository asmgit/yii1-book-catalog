<?php

// Config for tests. Reuse main config and override only what is needed.

$main = require dirname(__FILE__) . '/main.php';

return CMap::mergeArray($main, array(
    'components' => array(
        'db' => array(
            // Separate DB for tests so as not to touch real data
            'connectionString' => 'mysql:host=mysql;dbname=yii1_books_test',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => 'secret',
            'charset' => 'utf8',
        ),
        // Disable file logging for tests
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(),
        ),
    ),
));

