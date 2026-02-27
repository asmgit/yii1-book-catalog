<?php

return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Book Catalog',

    'preload' => array('log'),

    'import' => array(
        'application.models.*',
        'application.components.*',
        'application.controllers.*',
    ),

    'components' => array(
        'db' => array(
            'connectionString' => 'mysql:host=mysql;dbname=yii1_books',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => 'secret',
            'charset' => 'utf8',
        ),

        'user' => array(
            'allowAutoLogin' => true,
            'loginUrl' => array('site/login'),
        ),

        'authManager' => array(
            'class' => 'CPhpAuthManager',
            'defaultRoles' => array('guest'),
            'authFile' => dirname(__FILE__) . '/../data/auth.php',
        ),

        'sms' => array(
            'class' => 'application.components.SmsSender',
            'apiKey' => 'emulator', // test key from smspilot.ru
        ),

        'urlManager' => array(
            'urlFormat' => 'path',
            'showScriptName' => false,
            'rules' => array(
                'report/top-authors' => 'report/topAuthors',
                'book/<id:\d+>' => 'book/view',
                'author/<id:\d+>' => 'author/view',
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ),
        ),

        'errorHandler' => array(
            'errorAction' => 'site/error',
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
);

