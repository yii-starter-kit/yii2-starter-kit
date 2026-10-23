<?php

/** @var yii\web\View $this */
/** @var backend\modules\rbac\models\RbacAuthRule $model */

$this->title = Yii::t('frontend', 'Create Rule');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Rules'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-auth-rule-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
