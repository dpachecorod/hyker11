<?php

use yii\helpers\Url;
use common\models\Usuarios;
use common\models\TiposUsuarios;
use common\models\Permisos;
use common\models\Funciones;
use common\components\Helpers;

$usuario = \Yii::$app->user->getIdentity();

$session = Yii::$app->session;

?>


<!--Start sidebar-wrapper-->
<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
	<div class="brand-logo">
        <a href="<?= Url::to(['site/index']) ?>">
            <img src="<?= Url::to('@web/images/logo_inicio_blanco.png') ?>" class="logo-icon" alt="logo icon">
            <!-- <h5 class="logo-text">Dashtreme Admin</h5> -->
        </a>
    </div>
    <div class="user-details">
        <div class="media align-items-center user-pointer collapsed" data-toggle="collapse" data-target="#user-dropdown">
            <div class="avatar"><img id="img_perfil_sidebar" class="mr-3 side-user-img" src="<?= file_exists($usuario->getPath()) ? $usuario->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" alt="user avatar"></div>
            <div class="media-body">
                <h6 class="side-user-name"><?= $usuario->nombre ?></h6>
            </div>
        </div>
        <div id="user-dropdown" class="collapse">
            <ul class="user-setting-menu">
            	<?php if(isset($session['permisos'][129])){ ?>
                	<li><a href="<?= Url::to(['site/perfil']) ?>"><i class="icon-user"></i> Perfil</a></li>
            	<?php } ?>
            	<?php if(isset($session['permisos'][19])){ ?>
                	<li><a href="<?= Url::to(['site/configuracion']) ?>"><i class="icon-settings"></i> Configuración</a></li>
            	<?php } ?>
                <li><a href="<?= Url::to(['site/logout']) ?>" data-method="POST"><i class="icon-power"></i> Cerrar sesión</a></li>
            </ul>
        </div>
    </div>
	<ul class="sidebar-menu do-nicescrol">
		<li class="sidebar-header">MENÚ PRINCIPAL</li>
		<?php
			$permisos = Helpers::getfunctions(1);

			//Bandera para identificar si el permiso padre despliega menú en el sidebar (1)
			//o si arroja directamente vista en el content (0)
			$bandera = 1;

			foreach ($permisos as $key => $f1) {
				if ($key == 1) {
					$bandera = 1;?>
					<li><a href="<?= Url::to(['site/index']) ?>" class="waves-effect"><i class="zmdi zmdi-home"></i> <span>Inicio</span></a></li>
				<?php
				}
				if ($key == 2) {
					$bandera = 1;?>
					<li><a href="<?= Url::to(['clientes/index']) ?>" class="waves-effect"><i class="zmdi zmdi-accounts"></i> <span>Clientes</span></a></li>
				<?php
				}
				if ($key == 129) {
					$bandera = 1;?>
					<li><a href="<?= Url::to(['site/perfil']) ?>" class="waves-effect"><i class="zmdi zmdi-account"></i> <span>Perfil</span></a></li>
				<?php
				}
				
				if ($key == 148) {
					$bandera = 0;?>
					<li><a href="#" class="waves-effect">
						<i class="zmdi zmdi-view-web"></i> <span>Suscripciones</span><i class="fa fa-angle-left pull-right"></i>
					</a>
				<?php
				}
				if ($key == 8) {
					$bandera = 0;?>
					<li><a href="#" class="waves-effect">
						<i class="zmdi zmdi-account-box-mail"></i> <span>Usuarios</span><i class="fa fa-angle-left pull-right"></i>
					</a>
				<?php
				}
				if ($key == 19) {
					$bandera = 0;?>
					<li><a href="#" class="waves-effect">
						<i class="zmdi zmdi-settings"></i> <span>Configuración</span><i class="fa fa-angle-left pull-right"></i>
					</a>
				<?php
				}
				if ($key == 109) {
					$bandera = 0;?>
					<li><a href="#" class="waves-effect">
						<i class="zmdi zmdi-view-web"></i> <span>Página web</span><i class="fa fa-angle-left pull-right"></i>
					</a>
				<?php
				}
				$cont = count($f1);
				foreach ($f1 as $key2 => $f2) {

					if ($bandera == 0) {
						$funcion = Funciones::find()->where('id = '.$key2.' AND eliminado = 0')->all();

						if ($cont == count($f1)){ ?>
							<ul class="sidebar-submenu">
						<?php
						}

						if (is_null($funcion[0]->controlador) || $funcion[0]->controlador == "") { ?>
							<li><a href="javaScript:void();"><i class="zmdi zmdi-long-arrow-right"></i> <?= $funcion[0]->nombre; ?></a>
						<?php
						} else{ ?>

						<li><a href="<?= Url::to([''.$funcion[0]->controlador.'/'.$funcion[0]->accion.'']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> <?= $funcion[0]->nombre; ?></a>
						<?php
					  }

						if (is_null($funcion[0]->controlador) || $funcion[0]->controlador == "") {
							// echo "<pre>";
							// print_r($f2);
							// exit();
							$cont2 = count($f2);
							foreach ($f2 as $key3 => $f3) {

								$funcion2 = Funciones::find()->where('id = '.$key3.' AND eliminado = 0')->all();

								if ($cont2 == count($f2)){ ?>
									<ul class="sidebar-submenu">
								<?php
								} ?>

								<!-- <a href="javaScript:void();"><i class="zmdi zmdi-long-arrow-right"></i> Análisis del entorno</a> -->
								<li><a href="<?= Url::to([''.$funcion2[0]->controlador.'/'.$funcion2[0]->accion.'']) ?>"><i class="zmdi zmdi-long-arrow-right"></i> <?= $funcion2[0]->nombre; ?></a></li>

								<?php
								$cont2 -= 1;
								if ($cont2 == 0){ ?>
									</ul>
									</li>
								<?php
								}
							}
						} else { ?>
							</li>
						<?php
						}

						$cont -= 1;
						if ($cont == 0){ ?>
							</ul>
							</li>
						<?php
						}
					} else{
						$cont--;
					}
				}
			}
		?>
	</ul>
</div>
<!--End sidebar-wrapper-->
