<?php

class ReportController extends CController
{
    public function filters()
    {
        return array(
            'accessControl',
        );
    }

    public function accessRules()
    {
        return array(
            array('allow',
                'actions' => array('topAuthors'),
                'users' => array('*'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionTopAuthors($year = null)
    {
        // Prefer year from GET so the form can change the year
        if (isset($_GET['year']) && $_GET['year'] !== '') {
            $year = (int)$_GET['year'];
        }

        // If year is not set, take the maximum year from books (so there is data by default)
        if ($year === null || !$year) {
            $maxYear = (int)Yii::app()->db->createCommand('SELECT MAX(year) FROM book')->queryScalar();
            $year = $maxYear ?: (int)date('Y');
        }

        $command = Yii::app()->db->createCommand()
            ->select('a.id, a.name, COUNT(b.id) AS books_count')
            ->from('author a')
            ->join('book_author ba', 'ba.author_id = a.id')
            ->join('book b', 'b.id = ba.book_id')
            ->where('b.year = :year', array(':year' => (int)$year))
            ->group('a.id, a.name')
            ->order('books_count DESC')
            ->limit(10);

        $rows = $command->queryAll();

        $this->render('topAuthors', array(
            'year' => $year,
            'rows' => $rows,
        ));
    }
}

