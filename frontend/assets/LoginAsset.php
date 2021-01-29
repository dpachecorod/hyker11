<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class LoginAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plantilla_2/plugins/simplebar/css/simplebar.css',
        'plantilla_2/css/bootstrap.min.css',
        'plantilla_2/css/animate.css',
        'plantilla_2/css/icons.css',
        'plantilla_2/css/sidebar-menu.css',
        'plantilla_2/css/app-style.css',
        'css/plataforma/login.css',
    ];
    public $js = [
        //'plantilla/js/jquery.js',
        'plantilla_2/js/popper.min.js',
        'plantilla_2/js/bootstrap.min.js',
        'plantilla_2/plugins/simplebar/js/simplebar.js',
        'plantilla_2/js/sidebar-menu.js',
        'plantilla_2/js/app-script.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    ];
}
