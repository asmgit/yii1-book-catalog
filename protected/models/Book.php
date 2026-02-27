<?php

class Book extends CActiveRecord
{
    public $authorIds = array();
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'book';
    }

    public function rules()
    {
        return array(
            array('title, year', 'required'),
            array('year', 'numerical', 'integerOnly' => true, 'min' => 0),
            array('title, isbn, cover_image', 'length', 'max' => 255),
            array('description, authorIds', 'safe'),
        );
    }

    public function relations()
    {
        return array(
            'authors' => array(self::MANY_MANY, 'Author', 'book_author(book_id, author_id)'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'title' => 'Title',
            'year' => 'Year',
            'description' => 'Description',
            'isbn' => 'ISBN',
            'cover_image' => 'Cover image',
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

