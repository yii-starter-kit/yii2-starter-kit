<?php

/**
 * @var yii\web\View $this
 */

$this->title = Yii::t('backend', 'File Manager');

$this->params['breadcrumbs'][] = $this->title;

?>

<?php echo alexantr\elfinder\ElFinder::widget([
    'connectorRoute' => ['connector'],
    'settings' => [
        'height' => '500px',
        'width' => '100%'
    ],
    'buttonNoConflict' => true,
]) ?>