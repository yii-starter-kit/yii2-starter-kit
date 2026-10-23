<?php

namespace common\assets;

use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * AdminLTE 4 asset bundle.
 *
 * AdminLTE 4 is framework-agnostic: it expects Bootstrap 5's CSS and bundle to
 * be loaded separately, which `BootstrapPluginAsset` provides (it does not pull
 * jQuery). `YiiAsset` stays because the application's own `app.js` and Yii's
 * widgets still use jQuery.
 */
class AdminLte extends AssetBundle
{
    /**
     * @var string
     */
    public $sourcePath = '@vendor/almasaeed2010/adminlte/dist';
    /**
     * @var array
     */
    public $js = [
        'js/adminlte.min.js'
    ];
    /**
     * @var array
     */
    public $css = [
        '//fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic',
        'css/adminlte.min.css',
        // Opt-in palette that keeps the AdminLTE 3 colours the backend uses.
        'css/adminlte-colors-v3.min.css',
    ];
    /**
     * @var array
     */
    public $depends = [
        YiiAsset::class,
        BootstrapPluginAsset::class,
        FontAwesome::class,
    ];
}
