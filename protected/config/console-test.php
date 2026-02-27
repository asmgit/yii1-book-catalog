<?php

// Console config for test DB

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Book Catalog Console (tests)',

    'components' => array(
        'db' => array(
            'connectionString' => 'mysql:host=mysql;dbname=yii1_books_test',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => 'secret',
            'charset' => 'utf8',
        ),
        'authManager' => array(
            'class' => 'CPhpAuthManager',
            'defaultRoles' => array('guest'),
            'authFile' => dirname(__FILE__) . '/../data/auth.php',
        ),
        'sms' => array(
            'class' => 'application.components.SmsSender',
            'apiKey' => 'emulator',
        ),
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(),
        ),
    ),

    'commandMap' => array(
        'migrate' => array(
            'class' => 'system.cli.commands.MigrateCommand',
            'migrationPath' => 'application.migrations',
        ),
    ),
);

