<?php

class TestBookController extends BookController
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

class BookControllerTest extends ControllerTestCase
{
    public function testIndexAsGuest()
    {
        $controller = new TestBookController('book');
        $this->logout();

        $controller->actionIndex();
        $this->assertEquals('index', $controller->viewName);
        $this->assertArrayHasKey('dataProvider', $controller->viewData);
    }

    public function testViewExistingBookAsGuest()
    {
        $controller = new TestBookController('book');
        $this->logout();

        $book = Book::model()->find();
        $this->assertNotNull($book, 'No book in DB for test');

        $controller->actionView($book->id);
        $this->assertEquals('view', $controller->viewName);
        $this->assertInstanceOf(Book::class, $controller->viewData['model']);
    }

    public function testCreateFormAsAuthenticatedUser()
    {
        $controller = new TestBookController('book');
        $this->loginAs('admin', 'admin');

        $controller->actionCreate();
        $this->assertEquals('create', $controller->viewName);
        $this->assertInstanceOf(Book::class, $controller->viewData['model']);
    }

    public function testCreateBookWithPostRedirects()
    {
        $controller = new TestBookController('book');
        $this->loginAs('admin', 'admin');

        $this->getRequest()->redirectedTo = null;

        $_POST['Book'] = array(
            'title' => 'Book from controller test',
            'year' => 2026,
            'description' => 'Description',
        );

        $controller->actionCreate();
        $this->assertNotNull($controller->redirectUrl);

        $book = Book::model()->findByAttributes(array('title' => 'Book from controller test'));
        $this->assertNotNull($book);
        Book::model()->deleteByPk($book->id);
    }

    public function testUpdateFormAsAuthenticatedUser()
    {
        $controller = new TestBookController('book');
        $this->loginAs('admin', 'admin');

        $book = Book::model()->find();
        $this->assertNotNull($book);

        $controller->actionUpdate($book->id);
        $this->assertEquals('update', $controller->viewName);
    }

    public function testDeleteRequiresPost()
    {
        $controller = new BookController('book');
        $this->loginAs('admin', 'admin');

        $book = Book::model()->find();
        $this->assertNotNull($book);

        $_SERVER['REQUEST_METHOD'] = 'GET';

        $this->expectException(CHttpException::class);
        $controller->actionDelete($book->id);
    }

    public function testDeleteWithPostRemovesBook()
    {
        $controller = new BookController('book');
        $this->loginAs('admin', 'admin');

        $book = new Book();
        $book->title = 'Book to delete';
        $book->year = 2026;
        $this->assertTrue($book->save());
        $id = $book->id;

        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = array();
        $this->getRequest()->redirectedTo = null;

        ob_start();
        $controller->actionDelete($id);
        ob_end_clean();

        $this->assertNull(Book::model()->findByPk($id));
        $this->assertNotNull($this->getRequest()->redirectedTo);
    }
}

