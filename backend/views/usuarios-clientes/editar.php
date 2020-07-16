<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla/plugins/select2/css/select2.min.css');

$this->registerJsFile('@web/plantilla/plugins/select2/js/select2.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/usuarios-clientes/editar.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar';

$this->params['breadcrumbs'][] = 'Clientes';
$this->params['breadcrumbs'][] = $cliente->nombre;
$this->params['breadcrumbs'][] = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'clientes/index';
$this->params['ruta_breadcrumbs'][] = 'clientes/index';
$this->params['ruta_breadcrumbs'][] = 'usuarios-clientes/index?id='.$cliente->id;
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
					<label class="col-form-label form-control-label">Usuario</label>
					<input class="form-control" type="text" name="username" value="<?= $usuario->username ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Correo</label>
					<input class="form-control" type="text" name="email" value="<?= $usuario->email ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Tipo de usuario</label>
					<select class="form-control single-select" name="id_tipo_cliente">
						<?php foreach ($tiposClientes as $tipoCliente) {
							$selected = '';
							if($tipoCliente->id == $usuario->id_tipo_cliente)
								$selected = ' selected';
							echo '<option value="'.$tipoCliente->id.'"'.$selected.'>'.$tipoCliente->nombre.'</option>';
						} ?>
					</select>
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