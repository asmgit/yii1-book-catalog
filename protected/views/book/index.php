<h1>Books catalog</h1>

<?php if (!Yii::app()->user->isGuest): ?>
    <p><?php echo CHtml::link('Add book', array('create')); ?></p>
<?php endif; ?>

<?php foreach ($dataProvider->getData() as $book): ?>
    <div>
        <strong><?php echo CHtml::link(CHtml::encode($book->title), array('view', 'id' => $book->id)); ?></strong>
        (<?php echo (int)$book->year; ?>)
    </div>
<?php endforeach; ?>

