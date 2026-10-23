<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthItem $model */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Item',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-auth-item-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
