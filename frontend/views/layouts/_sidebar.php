<?php

use yii\helpers\Url;
use common\models\Usuarios;

$usuario = \Yii::$app->user->getIdentity();

$session = Yii::$app->session;

$suscIsValid = $usuario->suscripcionValida();
?>

<!--Start sidebar-wrapper-->
<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
    <div class="brand-logo">
        <a href="<?= Url::to(['plataforma/index']) ?>">
            <img src="<?= Url::to('@web/plantilla_2/images/logo_sidebar.png') ?>" class="logo-icon" alt="logo icon">
        </a>
    </div>
    <ul class="sidebar-menu do-nicescrol">
        <li class="sidebar-header">MENÚ PRINCIPAL</li>
        <li><a href="<?= Url::to(['plataforma/index']) ?>" class="waves-effect"><i class="zmdi zmdi-home"></i> <span>Inicio</span></a></li>
        <?php if($suscIsValid){?>
        <li>
            <a href="javaScript:void();" class="waves-effect">
                <i class="zmdi zmdi-assignment-check"></i> <span>Método Hiker 11</span><i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="sidebar-submenu">
                <li><a href="<?= Url::to(['diagnostico/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Diagnóstico empresarial</a></li>
                <li><a href="<?= Url::to(['canvas/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Canvas</a></li>
                <li><a href="<?= Url::to(['analisis/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Análisis del entorno</a></li>
                <li><a href="<?= Url::to(['foda/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Foda</a></li>
                <li><a href="<?= Url::to(['competencias/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Competencias centrales</a></li>
                <li><a href="<?= Url::to(['mision/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Misión y propósito</a></li>
                <li><a href="<?= Url::to(['vision/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Visión</a></li>
                <li><a href="<?= Url::to(['valores/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Valores</a></li>
                <li><a href="<?= Url::to(['motor/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Motor económico</a></li>
                <li><a href="<?= Url::to(['canvas-futuro/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Canvas futuro</a></li>
                <li><a href="<?= Url::to(['objetivos/instrucciones']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Objetivos estratégicos</a></li>
                <li><a href="<?= Url::to(['seguimiento/calendario']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> Seguimiento de objetivos</a></li>
            </ul>
        </li>
        <li><a href="<?= Url::to(['resultados/reporte']) ?>" class="waves-effect"><i class="zmdi zmdi-chart"></i> <span>Descarga tu planeación y reportes</span></a></li>
        <?php }?>
        <?php if($session['tipo'] == '1' && $suscIsValid){ ?>
            <li><a href="<?= Url::to(['usuarios/index']) ?>" class="waves-effect"><i class="zmdi zmdi-accounts"></i> <span>Usuarios</span></a></li>
        <?php } ?>
        <?php if($session['tipo'] == '1'){ ?>
            <li><a href="<?= Url::to(['plataforma/configuracion']) ?>" class="waves-effect"><i class="zmdi zmdi-settings"></i> <span>Configuración</span></a></li>
        <?php } ?>
        <li><a href="<?= Url::to(['plataforma/perfil']) ?>" class="waves-effect"><i class="zmdi zmdi-account-box-mail"></i> <span>Perfil</span></a></li>
        <?php if($session['tipo'] == '1'){ ?>
            <li><a href="<?= Url::to(['plataforma/suscripcion']) ?>" class="waves-effect"><i class="zmdi zmdi-accounts"></i> <span>Suscripción</span></a></li>
        <?php } ?>
    </ul>
</div>
<!--End sidebar-wrapper-->