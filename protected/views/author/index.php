<h1>Authors</h1>

<?php if (!Yii::app()->user->isGuest): ?>
    <p><?php echo CHtml::link('Add author', array('create')); ?></p>
<?php endif; ?>

<?php foreach ($dataProvider->getData() as $author): ?>
    <div>
        <?php echo CHtml::link(CHtml::encode($author->name), array('view', 'id' => $author->id)); ?>
    </div>
<?php endforeach; ?>

