<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthItemChild $model */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Child Item',
]) . $model->parent;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Child Items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->parent, 'url' => ['view', 'parent' => $model->parent, 'child' => $model->child]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="rbac-auth-item-child-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
