<?php

class TestReportController extends ReportController
{
    public $viewName;
    public $viewData;

    public function render($view, $data = null, $return = false)
    {
        $this->viewName = $view;
        $this->viewData = $data;
    }
}

class ReportControllerWebTest extends ControllerTestCase
{
    public function testTopAuthorsActionRenders()
    {
        $controller = new TestReportController('report');

        $controller->actionTopAuthors(2024);

        $this->assertEquals('topAuthors', $controller->viewName);
        $this->assertArrayHasKey('rows', $controller->viewData);
    }
}

