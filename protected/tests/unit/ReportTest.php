<?php

use PHPUnit\Framework\TestCase;

class ReportTest extends TestCase
{
    public function testTopAuthorsReportFor2024()
    {
        $year = 2024;

        $rows = Yii::app()->db->createCommand()
            ->select('a.id, a.name, COUNT(b.id) AS books_count')
            ->from('author a')
            ->join('book_author ba', 'ba.author_id = a.id')
            ->join('book b', 'b.id = ba.book_id')
            ->where('b.year = :year', array(':year' => (int)$year))
            ->group('a.id, a.name')
            ->order('books_count DESC')
            ->queryAll();
        if (empty($rows)) {
            $this->markTestSkipped('No data for report; probably run without seed');
        }
    }
}

