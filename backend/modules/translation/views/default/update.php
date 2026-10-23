<?php

/**
 * @var yii\web\View $this
 * @var \common\base\MultiModel $model
 * @var array $languages
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
        'modelClass' => 'I18n Source Message',
    ]) . ' ' . $model->getModel('source')->message;

$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'I18n Source Messages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->getModel('source')->message, 'url' => ['update', 'id' => $model->getModel('source')->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

?>

<?php echo $this->render('_form', [
    'model' => $model,
    'languages' => $languages,
]) ?>
