<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthItem $model */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Item',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->name]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="rbac-auth-item-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
