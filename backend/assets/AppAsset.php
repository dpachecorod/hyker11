<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plantilla/plugins/simplebar/css/simplebar.css',
        'plantilla/css/bootstrap.min.css',
        'plantilla/css/animate.css',
        'plantilla/css/icons.css',
        'plantilla/css/sidebar-menu.css',
        'plantilla/plugins/notifications/css/lobibox.min.css',
        'plantilla/css/app-style.css',
    ];
    public $js = [
        //'plantilla/js/jquery.min.js',
        'plantilla/js/popper.min.js',
        'plantilla/js/bootstrap.min.js',
        'plantilla/plugins/simplebar/js/simplebar.js',
        'plantilla/js/sidebar-menu.js',
        'plantilla/plugins/notifications/js/lobibox.min.js',
        'plantilla/plugins/notifications/js/notifications.min.js',
        'plantilla/js/app-script.js',
        'js/permisos/permisos.js'
    ];
    public $depends = [
        'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    ];
}
