<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Dashboard2 fronted application asset bundle.
 */
class DashboardAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plantilla_2/plugins/simplebar/css/simplebar.css',
        'plantilla_2/css/bootstrap.min.css',
        'plantilla_2/css/animate.css',
        'plantilla_2/css/icons.css',
        'plantilla_2/css/sidebar-menu.css',
        'plantilla_2/plugins/notifications/css/lobibox.min.css',
        'plantilla_2/css/app-style.css',
        'css/plataforma/card.css',
        'css/plataforma/suscripcion.css',
    ];
    public $js = [
        //'plantilla_2/js/jquery.min.js',
        'plantilla_2/js/popper.min.js',
        'plantilla_2/js/bootstrap.min.js',
        'plantilla_2/plugins/simplebar/js/simplebar.js',
        'plantilla_2/js/sidebar-menu.js',
        'plantilla_2/plugins/notifications/js/lobibox.min.js',
        'plantilla_2/plugins/notifications/js/notifications.min.js',
        'plantilla_2/js/app-script.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    ];
}
