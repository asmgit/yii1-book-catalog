<?php

class TestAuthorController extends AuthorController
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

class AuthorControllerTest extends ControllerTestCase
{
    public function testIndexAsGuest()
    {
        $controller = new TestAuthorController('author');
        $this->logout();

        $controller->actionIndex();
        $this->assertEquals('index', $controller->viewName);
    }

    public function testViewExistingAuthorAsGuest()
    {
        $controller = new TestAuthorController('author');
        $this->logout();

        $author = Author::model()->findByAttributes(array('name' => 'Ivan Ivanov'));
        if ($author === null) {
            $this->markTestSkipped('Seed author not found');
        }

        $controller->actionView($author->id);
        $this->assertEquals('view', $controller->viewName);
        $this->assertInstanceOf(Author::class, $controller->viewData['model']);
    }

    public function testCreateFormAsAuthenticatedUser()
    {
        $controller = new TestAuthorController('author');
        $this->loginAs('admin', 'admin');

        $controller->actionCreate();
        $this->assertEquals('create', $controller->viewName);
    }

    public function testCreateAuthorWithPostRedirects()
    {
        $controller = new TestAuthorController('author');
        $this->loginAs('admin', 'admin');

        $this->getRequest()->redirectedTo = null;

        $_POST['Author'] = array(
            'name' => 'Author from controller test',
        );

        $controller->actionCreate();
        $this->assertNotNull($controller->redirectUrl);

        $author = Author::model()->findByAttributes(array('name' => 'Author from controller test'));
        $this->assertNotNull($author);
        Author::model()->deleteByPk($author->id);
    }

    public function testUpdateFormAsAuthenticatedUser()
    {
        $controller = new TestAuthorController('author');
        $this->loginAs('admin', 'admin');

        $author = Author::model()->findByAttributes(array('name' => 'Ivan Ivanov'));
        if ($author === null) {
            $this->markTestSkipped('Seed author not found');
        }

        $controller->actionUpdate($author->id);
        $this->assertEquals('update', $controller->viewName);
    }

    public function testDeleteRequiresPost()
    {
        $controller = new AuthorController('author');
        $this->loginAs('admin', 'admin');

        $author = Author::model()->findByAttributes(array('name' => 'Ivan Ivanov'));
        if ($author === null) {
            $this->markTestSkipped('Seed author not found');
        }

        $_SERVER['REQUEST_METHOD'] = 'GET';

        $this->expectException(CHttpException::class);
        $controller->actionDelete($author->id);
    }
}

