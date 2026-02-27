<?php

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Book Catalog Console',

    'components' => array(
        'db' => array(
            'connectionString' => 'mysql:host=mysql;dbname=yii1_books',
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
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
            ),
        ),
    ),
    'commandMap' => array(
        'migrate' => array(
            'class' => 'system.cli.commands.MigrateCommand',
            'migrationPath' => 'application.migrations',
        ),
    ),
);

