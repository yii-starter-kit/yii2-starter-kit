<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthAssignment $model */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Assignment',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Assignments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-auth-assignment-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
