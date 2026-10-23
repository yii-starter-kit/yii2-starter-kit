<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthRule $model */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Rule',
]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Rules'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->name]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="rbac-auth-rule-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
