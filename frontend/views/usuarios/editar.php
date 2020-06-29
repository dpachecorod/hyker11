<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla_2/plugins/select2/css/select2.min.css');
$this->registerCssFile('@web/plantilla_2/plugins/switchery/css/switchery.min.css');

$this->registerJsFile('@web/plantilla_2/plugins/select2/js/select2.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/usuarios/editar.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->title = 'Editar';

$this->params['breadcrumbs'][] = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'usuarios/index';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $usuario->nombre ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Apellido</label>
					<input class="form-control" type="text" name="apellido" value="<?= $usuario->apellido ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Tipo de usuario</label>
					<select class="form-control single-select" name="id_tipo_usuario">
						<?php foreach ($tiposUsuarios as $tipoUsuario) {
							$selected = '';
							if($tipoUsuario->id == $usuario->id_tipo_cliente)
								$selected = ' selected';

							echo '<option value="'.$tipoUsuario->id.'"'.$selected.'>'.$tipoUsuario->nombre.'</option>';
						} ?>
					</select>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Correo</label>
					<input class="form-control" type="text" name="email" value="<?= $usuario->email ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Usuario</label>
					<input class="form-control" type="text" name="username" value="<?= $usuario->username ?>">
				</div>

				<div class="form-group col-lg-4 text-center">
					<label class="col-form-label form-control-label">Modificar contraseña</label><br>
					<input type="checkbox" id="modificar_password" name="modificar_password" class="js-switch" data-color="#02ba5a" data-secondary-color="#eb5076"/>
	          	</div>

				<div class="form-group col-lg-4">
					<label class="col-form-label form-control-label">Contraseña</label>
					<input class="form-control" type="password" id="input_password" name="password" value="******" disabled>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>