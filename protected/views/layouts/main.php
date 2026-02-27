<?php /* Simple layout without styling */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo CHtml::encode(Yii::app()->name); ?></title>
</head>
<body>
<div>
    <?php if (Yii::app()->user->isGuest): ?>
        <?php echo CHtml::link('Login', array('site/login')); ?>
    <?php else: ?>
        User: <?php echo CHtml::encode(Yii::app()->user->name); ?>
        <?php echo CHtml::link('Logout', array('site/logout')); ?>
    <?php endif; ?>
    |
    <?php echo CHtml::link('Books', array('book/index')); ?> |
    <?php echo CHtml::link('Authors', array('author/index')); ?> |
    <?php echo CHtml::link('Top authors', array('report/topAuthors')); ?>
</div>
<hr>
<?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
    <div><?php echo CHtml::encode($message); ?></div>
<?php endforeach; ?>

<?php echo $content; ?>
</body>
</html>

