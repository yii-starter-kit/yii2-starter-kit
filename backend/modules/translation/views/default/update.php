<?php

/**
 * @var yii\web\View $this
 * @var \common\base\MultiModel $model
 * @var array $languages
 */

// The controller always registers the Source model under the `source` key.
/** @var \backend\modules\translation\models\Source $source */
$source = $model->getModel('source');

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
        'modelClass' => 'I18n Source Message',
    ]) . ' ' . $source->message;

$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'I18n Source Messages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $source->message, 'url' => ['update', 'id' => $source->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');

?>

<?php echo $this->render('_form', [
    'model' => $model,
    'languages' => $languages,
]) ?>
