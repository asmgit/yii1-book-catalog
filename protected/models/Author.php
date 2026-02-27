<?php

class Author extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'author';
    }

    public function rules()
    {
        return array(
            array('name', 'required'),
            array('name', 'length', 'max' => 255),
        );
    }

    public function relations()
    {
        return array(
            'books' => array(self::MANY_MANY, 'Book', 'book_author(author_id, book_id)'),
            'subscriptions' => array(self::HAS_MANY, 'Subscription', 'author_id'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'name' => 'Full name',
            'created_at' => 'Created at',
            'updated_at' => 'Updated at',
        );
    }

    public function beforeSave()
    {
        $now = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;

        return parent::beforeSave();
    }
}

