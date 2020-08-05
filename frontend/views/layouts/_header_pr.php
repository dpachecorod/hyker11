<?php

use yii\helpers\Url;
use common\models\Usuarios;

$usuario = \Yii::$app->user->getIdentity();

$session = Yii::$app->session;

?>

<!--Start topbar header-->
<header class="topbar-nav">
    <nav class="navbar navbar-expand fixed-top" style="z-index: 1001 !important;">
        <ul class="navbar-nav mr-auto align-items-center">
            <li class="nav-item">
                <a class="nav-link toggle-menu" href="javascript:void();">
                    <i class="icon-menu menu-icon"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav align-items-center right-nav-link">
            <li class="nav-item dropdown-lg">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="javascript:void();">
                    <i class="fa fa-envelope-open-o"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Sin mensajes por ahora
                            <span class="badge badge-light">0</span>
                        </li>
                        <li class="list-group-item text-center"><a href="javaScript:void();" class="color_blanco">Ver todos los mensajes</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item dropdown-lg">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="javascript:void();">
                <i class="fa fa-bell-o"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Sin notificaciones por ahora
                            <span class="badge badge-info">0</span>
                        </li>
                        <li class="list-group-item text-center"><a href="javaScript:void();" class="color_blanco">Ver todas las notifiaciones</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
                    <span class="user-profile"><img id="img_perfil_header" src="<?= file_exists($usuario->getPath()) ? $usuario->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" class="img-circle" alt="user avatar"></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right dropdown_funciones_header">
                    <li class="dropdowna-item user-details">
                        <a href="javaScript:void();">
                            <div class="media">
                                <div class="avatar"><img id="img_perfil_header_2" class="align-self-start mr-3" src="<?= file_exists($usuario->getPath()) ? $usuario->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" alt="user avatar"></div>
                                <div class="media-body">
                                    <h6 class="mt-2 user-title"><?= $usuario->nombre ?></h6>
                                    <p class="user-subtitle"><?= $usuario->email ?></p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="dropdown-divider"></li>
                    <li class="dropdowna-item"><a href="<?= Url::to(['plataforma/perfil']) ?>" class="color_blanco"><i class="icon-user mr-2"></i> Perfil</a></li>
                    <?php if($session['tipo'] == '1'){ ?>
                        <li class="dropdown-divider"></li>
                        <li class="dropdowna-item"><a href="<?= Url::to(['plataforma/configuracion']) ?>" class="color_blanco"><i class="icon-settings mr-2"></i> Configuración</a></li>
                    <?php } ?>
                    <li class="dropdown-divider"></li>
                    <li class="dropdowna-item"><a href="<?= Url::to(['site/logout']) ?>" class="color_blanco" data-method="POST"><i class="icon-power mr-2"></i> Cerrar sesión</a></li>
                </ul>
            </li>
        </ul>
    </nav>
</header>
<!--End topbar header-->