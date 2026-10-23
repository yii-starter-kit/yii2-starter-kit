<?php

/**
 * @var yii\web\View $this
 * @var common\models\ArticleCategory $model
 * @var common\models\ArticleCategory[] $categories
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
        'modelClass' => 'Article Category',
    ]) . ' ' . $model->title;

$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Article Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

?>

<?php echo $this->render('_form', [
    'model' => $model,
    'categories' => $categories,
]) ?>
