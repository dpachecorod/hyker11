<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/plataforma/perfil.css');
$this->registerCssFile('@web/plantilla_2/plugins/switchery/css/switchery.min.css');

$this->registerJsFile('@web/plantilla_2/plugins/alerts-boxes/js/sweetalert.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/plataforma/perfil.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetMensajes = ListView::begin([
    'dataProvider' => $mensajesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_mensaje',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Mensaje {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Perfil';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = '';

?>

<input type="hidden" id="id_usuario" value="<?= $usuario->id ?>">

<div class="row">
	<div class="col-lg-4">
		<div class="card profile-card-2">
			<div class="card-img-block">
				<img class="img-fluid" src="<?= Url::to('@web/images/portada_perfil.png') ?>" alt="Card image cap">
			</div>
			<div class="card-body pt-5">
				<img id="img_preview_foto" src="<?= file_exists($usuario->getPath()) ? $usuario->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-toggle="modal" data-bigimage="<?= file_exists($usuario->getPath()) ? $usuario->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-target="#myModal" alt="profile-image" class="profile img_perfil">
				<h5 class="card-title"><?= $usuario->nombre.' '.$usuario->apellido ?></h5> 
				<a href="javascript:void();"><i class="zmdi zmdi-balance"></i> <span><?= $usuario->obtenerCliente()->nombre ?></span></a><br>
				<a href="javascript:void();"><i class="zmdi zmdi-receipt"></i> <span><?= $usuario->obtenerCliente()->obtenerTipoEmpresa() ?></span></a><br>
				<a href="javascript:void();"><i class="zmdi zmdi-account-box-mail"></i> <span><?= $usuario->obtenerTipoCliente()->nombre ?></span></a><br>
				<a href="javascript:void();"><i class="zmdi zmdi-calendar"></i> <span><?= $usuario->obtenerFechaRegistro() ?></span></a>
				<div class="row mt-3">
					<div class="col-lg-12 text-right">
						<form id="form_foto" action="" method="POST" enctype="multipart/form-data" style="display: inline;">										
							<input type="file" id="input_foto_usuario" name="imagen_foto" class="d-none">									
							<a href="javascript:void(0)" id="btn_abrir_input_foto" class="btn btn-primary">Cargar imagen</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
					<li class="nav-item">
						<a href="javascript:void();" data-target="#profile" data-toggle="pill" class="nav-link active"><i class="icon-user"></i> <span class="hidden-xs">Perfil</span></a>
					</li>
					<li class="nav-item">
						<a href="javascript:void();" data-target="#messages" data-toggle="pill" class="nav-link"><i class="icon-envelope-open"></i> <span class="hidden-xs">Mensajes</span></a>
					</li>
				</ul>
				<div class="tab-content p-3">
					<div class="tab-pane active" id="profile">
						<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Nombre</label>
								<div class="col-lg-9">
									<input class="form-control" type="text" name="nombre" value="<?= $usuario->nombre ?>">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Apellido</label>
								<div class="col-lg-9">
									<input class="form-control" type="text" name="apellido" value="<?= $usuario->apellido ?>">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Correo</label>
								<div class="col-lg-9">
									<input class="form-control" type="email" name="email" value="<?= $usuario->email ?>">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Usuario</label>
								<div class="col-lg-9">
									<input class="form-control" type="username" name="username" value="<?= $usuario->username ?>">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Modificar contraseña</label>
								<div class="col-lg-9">
									<input type="checkbox" id="modificar_password" name="modificar_password" class="js-switch" data-color="#02ba5a" data-secondary-color="#eb5076"/>
								</div>
			              	</div>
							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Contraseña</label>
								<div class="col-lg-9">
									<input id="input_password" class="form-control" type="password" name="password" value="******" disabled>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-lg-12 text-right">
									<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
								</div>
							</div>
						<?php ActiveForm::end(); ?>
					</div>
					<div class="tab-pane" id="messages">
						<div class="table-responsive">
							<table class="table table-hover table-striped">
								<tbody>                                    
									<?php if (isset($dataProvider) && $dataProvider->totalCount > 0) { ?>
										<?= $widgetMensajes->renderItems(); ?>
									<?php }else{ ?>
										Sin mensajes por ahora.
									<?php } ?>
								</tbody> 
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>        
				<img src="//media.tenor.com/images/556e9ff845b7dd0c62dcdbbb00babb4b/tenor.gif" alt="" id="image" class="img-fluid">
			</div>
		</div>
	</div>
</div> 
