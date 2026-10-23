<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthItemChild $model */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Child Item',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Child Items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-auth-item-child-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
