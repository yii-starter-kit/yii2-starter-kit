<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthAssignment $model */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Assignment',
]) . ' ' . $model->item_name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Assignments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->item_name, 'url' => ['view', 'item_name' => $model->item_name, 'user_id' => $model->user_id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="rbac-auth-assignment-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
