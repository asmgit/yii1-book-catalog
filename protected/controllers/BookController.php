<?php

class BookController extends CController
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
                'actions' => array('index', 'view'),
                'users' => array('*'),
            ),
            array('allow',
                'actions' => array('create', 'update', 'delete'),
                'users' => array('@'),
            ),
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionIndex()
    {
        $dataProvider = new CActiveDataProvider('Book', array(
            'pagination' => array('pageSize' => 20),
            'sort' => array('defaultOrder' => 't.created_at DESC'),
        ));
        $this->render('index', array('dataProvider' => $dataProvider));
    }

    public function actionView($id)
    {
        $model = $this->loadModel($id);
        $this->render('view', array('model' => $model));
    }

    public function actionCreate()
    {
        $model = new Book();

        if (isset($_POST['Book'])) {
            $model->attributes = $_POST['Book'];

            if (isset($_POST['Book']['authorIds'])) {
                $model->authorIds = $_POST['Book']['authorIds'];
            }

            $uploadedFile = CUploadedFile::getInstance($model, 'cover_image');
            if ($uploadedFile !== null) {
                $fileName = uniqid('cover_') . '.' . $uploadedFile->extensionName;
                $model->cover_image = $fileName;
            }

            if ($model->save()) {
                $this->saveAuthors($model);

                if ($uploadedFile !== null) {
                    $uploadPath = Yii::getPathOfAlias('webroot') . '/uploads/' . $model->cover_image;
                    $uploadedFile->saveAs($uploadPath);
                }

                $this->notifySubscribers($model);

                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('create', array(
            'model' => $model,
            'authors' => CHtml::listData(Author::model()->findAll(), 'id', 'name'),
        ));
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        $model->authorIds = CHtml::listData($model->authors, 'id', 'id');

        if (isset($_POST['Book'])) {
            $model->attributes = $_POST['Book'];

            if (isset($_POST['Book']['authorIds'])) {
                $model->authorIds = $_POST['Book']['authorIds'];
            } else {
                $model->authorIds = array();
            }

            $uploadedFile = CUploadedFile::getInstance($model, 'cover_image');
            if ($uploadedFile !== null) {
                $fileName = uniqid('cover_') . '.' . $uploadedFile->extensionName;
                $model->cover_image = $fileName;
            }

            if ($model->save()) {
                $this->saveAuthors($model);

                if ($uploadedFile !== null) {
                    $uploadPath = Yii::getPathOfAlias('webroot') . '/uploads/' . $model->cover_image;
                    $uploadedFile->saveAs($uploadPath);
                }

                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('update', array(
            'model' => $model,
            'authors' => CHtml::listData(Author::model()->findAll(), 'id', 'name'),
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest) {
            $this->loadModel($id)->delete();
            if (!isset($_GET['ajax'])) {
                $this->redirect(array('index'));
            }
        } else {
            throw new CHttpException(400, 'Bad request.');
        }
    }

    protected function loadModel($id)
    {
        $model = Book::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Book not found.');
        }
        return $model;
    }

    protected function saveAuthors(Book $model)
    {
        Yii::app()->db->createCommand()
            ->delete('book_author', 'book_id=:id', array(':id' => $model->id));

        if (!empty($model->authorIds) && is_array($model->authorIds)) {
            foreach ($model->authorIds as $authorId) {
                Yii::app()->db->createCommand()->insert('book_author', array(
                    'book_id' => $model->id,
                    'author_id' => (int)$authorId,
                ));
            }
        }
    }

    protected function notifySubscribers(Book $book)
    {
        foreach ($book->authors as $author) {
            foreach ($author->subscriptions as $subscription) {
                $message = 'New book by ' . $author->name . ': ' . $book->title;
                Yii::app()->sms->send($subscription->phone, $message);
            }
        }
    }
}

