<?php

class m000000_000000_init extends CDbMigration
{
    public function up()
    {
        // Authors
        $this->createTable('author', array(
            'id' => 'pk',
            'name' => 'string NOT NULL',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime NOT NULL',
        ));

        // Users (authenticated users)
        $this->createTable('user', array(
            'id' => 'pk',
            'username' => 'string NOT NULL',
            'password_hash' => 'string NOT NULL',
            'role' => "string NOT NULL DEFAULT 'user'",
            'phone' => 'string',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime NOT NULL',
        ));
        $this->createIndex('ux_user_username', 'user', 'username', true);

        // Books
        $this->createTable('book', array(
            'id' => 'pk',
            'title' => 'string NOT NULL',
            'year' => 'int(4) NOT NULL',
            'description' => 'text',
            'isbn' => 'string',
            'cover_image' => 'string',
            'created_at' => 'datetime NOT NULL',
            'updated_at' => 'datetime NOT NULL',
        ));

        // Pivot: book_author (many-to-many, author_id -> user.id)
        $this->createTable('book_author', array(
            'book_id' => 'int NOT NULL',
            'author_id' => 'int NOT NULL',
        ));
        $this->addPrimaryKey('pk_book_author', 'book_author', 'book_id, author_id');

        // Subscriptions: guest subscriptions to authors via phone (author_id -> user.id)
        $this->createTable('subscription', array(
            'id' => 'pk',
            'author_id' => 'int NOT NULL',
            'phone' => 'string NOT NULL',
            'created_at' => 'datetime NOT NULL',
        ));

        // Foreign keys
        $this->addForeignKey('fk_book_author_book', 'book_author', 'book_id', 'book', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_book_author_author', 'book_author', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_subscription_author', 'subscription', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');

        // Seed an example admin user (username: admin, password: admin)
        $now = date('Y-m-d H:i:s');
        $this->insert('user', array(
            'username' => 'admin',
            'password_hash' => CPasswordHelper::hashPassword('admin'),
            'role' => 'user',
            'phone' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ));
    }

    public function down()
    {
        $this->dropForeignKey('fk_subscription_author', 'subscription');
        $this->dropForeignKey('fk_book_author_author', 'book_author');
        $this->dropForeignKey('fk_book_author_book', 'book_author');

        $this->dropTable('subscription');
        $this->dropTable('book_author');
        $this->dropTable('book');
        $this->dropTable('author');
        $this->dropTable('user');
    }
}

