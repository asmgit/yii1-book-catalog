<?php

// Bootstrap for PHPUnit tests with Yii1

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', 3);

$root = dirname(__FILE__) . '/..';

require $root . '/../vendor/autoload.php';
require $root . '/../vendor/yiisoft/yii/framework/yii.php';

// Common application config for tests
$config = require $root . '/config/test.php';

Yii::createWebApplication($config);

// Base class for controller tests
require_once $root . '/tests/unit/ControllerTestCase.php';

// Special request class for tests so redirect does not terminate execution.
class TestHttpRequest extends CHttpRequest
{
    public $redirectedTo;

    public function redirect($url, $terminate = true, $statusCode = 302)
    {
        $this->redirectedTo = $url;
        // Do not call parent::redirect to avoid Yii::app()->end()
    }
}

Yii::app()->setComponent('request', new TestHttpRequest());

// Initialize minimal set of server variables
// so that CHttpRequest can determine URI and method.
if (!isset($_SERVER['REQUEST_URI'])) {
    $_SERVER['REQUEST_URI'] = '/';
}
if (!isset($_SERVER['SCRIPT_NAME'])) {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}
if (!isset($_SERVER['HTTP_HOST'])) {
    $_SERVER['HTTP_HOST'] = 'localhost';
}
if (!isset($_SERVER['REQUEST_METHOD'])) {
    $_SERVER['REQUEST_METHOD'] = 'GET';
}

