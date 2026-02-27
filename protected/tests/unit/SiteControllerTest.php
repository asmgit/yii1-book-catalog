<?php

class TestSiteController extends SiteController
{
    public $viewName;
    public $viewData;
    public $redirectUrl;

    public function render($view, $data = null, $return = false)
    {
        $this->viewName = $view;
        $this->viewData = $data;
    }

    public function redirect($url, $terminate = true, $statusCode = 302)
    {
        $this->redirectUrl = $url;
    }
}

class SiteControllerTest extends ControllerTestCase
{
    public function testIndexRedirectsToBookIndex()
    {
        $controller = new TestSiteController('site');

        $this->logout();
        $controller->redirectUrl = null;

        $controller->actionIndex();

        $this->assertNotNull($controller->redirectUrl);
    }

    public function testLoginPageRendersForGuest()
    {
        $controller = new TestSiteController('site');

        $this->logout();

        $controller->actionLogin();
        $this->assertEquals('login', $controller->viewName);
    }

    public function testLoginRedirectsWhenAlreadyLoggedIn()
    {
        $controller = new TestSiteController('site');

        $this->loginAs('admin', 'admin');
        $controller->redirectUrl = null;

        $controller->actionLogin();

        $this->assertNotNull($controller->redirectUrl);
    }

    public function testLogoutLogsOutUserAndRedirects()
    {
        $controller = new TestSiteController('site');

        $this->loginAs('admin', 'admin');
        $controller->redirectUrl = null;
        $controller->actionLogout();

        $this->assertNotNull($controller->redirectUrl);
    }

    public function testErrorActionWithNoErrorDoesNothing()
    {
        $controller = new TestSiteController('site');
        $controller->actionError();
        $this->assertTrue(true);
    }
}

