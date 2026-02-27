<?php

class m000000_000001_seed_demo_data extends CDbMigration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $db = $this->getDbConnection();

        // Authors (separate author table)
        $authors = array(
            'author1' => array('id' => 1, 'name' => 'Ivan Ivanov'),
            'author2' => array('id' => 2, 'name' => 'Peter Petrov'),
            'author3' => array('id' => 3, 'name' => 'Anna Smirnova'),
        );

        $authorIds = array();
        foreach ($authors as $key => $a) {
            $this->insert('author', array(
                'id' => $a['id'],
                'name' => $a['name'],
                'created_at' => $now,
                'updated_at' => $now,
            ));
            $authorIds[$key] = $a['id'];
        }

        // Books
        $bookIds = array();

        // 2024
        $this->insert('book', array(
            'title' => 'PHP and MySQL Basics',
            'year' => 2024,
            'description' => 'Introduction to PHP development and working with MySQL databases.',
            'isbn' => '978-5-00000-000-1',
            'cover_image' => 'cover-php-mysql.svg',
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $bookIds['php_mysql'] = (int)$db->getLastInsertID();

        $this->insert('book', array(
            'title' => 'PHP Design Patterns',
            'year' => 2024,
            'description' => 'Practical examples of using design patterns in PHP.',
            'isbn' => '978-5-00000-000-5',
            'cover_image' => 'cover-php-advanced.svg',
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $bookIds['php_patterns'] = (int)$db->getLastInsertID();

        $this->insert('book', array(
            'title' => 'Modern JavaScript',
            'year' => 2024,
            'description' => 'ES6+ and modern frontend development approaches.',
            'isbn' => '978-5-00000-000-3',
            'cover_image' => 'cover-js.svg',
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $bookIds['js'] = (int)$db->getLastInsertID();

        // 2025
        $this->insert('book', array(
            'title' => 'Yii Framework in Practice',
            'year' => 2025,
            'description' => 'Practical guide to building web applications with Yii.',
            'isbn' => '978-5-00000-000-2',
            'cover_image' => 'cover-yii.svg',
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $bookIds['yii'] = (int)$db->getLastInsertID();

        $this->insert('book', array(
            'title' => 'Advanced PHP Programming',
            'year' => 2025,
            'description' => 'Advanced PHP programming patterns and best practices.',
            'isbn' => '978-5-00000-000-4',
            'cover_image' => 'cover-php-advanced.svg',
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $bookIds['php_advanced'] = (int)$db->getLastInsertID();

        // book_author links (many-to-many)
        // 2024:
        //  - "PHP and MySQL Basics": Ivan + Peter
        //  - "PHP Design Patterns": Ivan
        //  - "Modern JavaScript": Anna
        $this->insert('book_author', array('book_id' => $bookIds['php_mysql'], 'author_id' => $authorIds['author1']));
        $this->insert('book_author', array('book_id' => $bookIds['php_mysql'], 'author_id' => $authorIds['author2']));
        $this->insert('book_author', array('book_id' => $bookIds['php_patterns'], 'author_id' => $authorIds['author1']));
        $this->insert('book_author', array('book_id' => $bookIds['js'], 'author_id' => $authorIds['author3']));

        // 2025:
        //  - "Yii Framework in Practice": Peter + Anna
        //  - "Advanced PHP Programming": Peter
        $this->insert('book_author', array('book_id' => $bookIds['yii'], 'author_id' => $authorIds['author2']));
        $this->insert('book_author', array('book_id' => $bookIds['yii'], 'author_id' => $authorIds['author3']));
        $this->insert('book_author', array('book_id' => $bookIds['php_advanced'], 'author_id' => $authorIds['author2']));

        // Subscriptions for guests to test SMS notifications
        $this->insert('subscription', array(
            'author_id' => $authorIds['author1'],
            'phone' => '79990000001',
            'created_at' => $now,
        ));
        $this->insert('subscription', array(
            'author_id' => $authorIds['author2'],
            'phone' => '79990000002',
            'created_at' => $now,
        ));
        $this->insert('subscription', array(
            'author_id' => $authorIds['author3'],
            'phone' => '79990000003',
            'created_at' => $now,
        ));
    }

    public function down()
    {
        // Remove subscriptions
        $this->delete('subscription', "phone IN ('79990000001','79990000002','79990000003')");

        // Remove books by titles (more robust than relying on IDs)
        $titles = array(
            'PHP and MySQL Basics',
            'PHP Design Patterns',
            'Modern JavaScript',
            'Yii Framework in Practice',
            'Advanced PHP Programming',
        );

        foreach ($titles as $title) {
            $this->delete('book', 'title=:t', array(':t' => $title));
        }

        // Remove authors
        $this->delete('author', 'id IN (1,2,3)');
    }
}

