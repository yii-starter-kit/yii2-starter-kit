<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\base\MultiModel $model
 * @var array $languages
 */

?>

<?php $form = ActiveForm::begin(); ?>

<?php
// The controller always registers the Source model under the `source` key.
/** @var \backend\modules\translation\models\Source $source */
$source = $model->getModel('source');
?>

<?php echo $form->field($source, 'category')->textInput(['maxlength' => 32]) ?>

<?php echo $form->field($source, 'message')->textInput() ?>

<?php if (!$source->isNewRecord) { ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title"><?php echo Yii::t('backend', 'Translations') ?></h3>
        </div>
        <div class="panel-body">
            <?php foreach ($languages as $language => $name) {
                echo $form->field($model->getModel($language), 'translation')->textInput([
                    'id' => $language . '-translation',
                    'name' => $language . '[translation]',
                ])->label($name);
            } ?>
        </div>
    </div>
<?php } ?>

<div class="mb-3">
    <?php echo Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
