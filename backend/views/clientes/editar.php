<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/clientes/editar.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar';

$this->params['breadcrumbs'][] = 'Clientes';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'clientes/index';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $cliente->nombre ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="form-control-label">Sector</label>
					<select class="form-control single-select" name="id_sector">
						<?php foreach ($sectores as $sector) {
							$selected = '';
							if($cliente->id_sector == $sector->id)
								$selected = ' selected';
							echo '<option value="'.$sector->id.'"'.$selected.'>'.$sector->nombre.'</option>';
						} ?>
					</select>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Ingresos</label>
					<input class="form-control" type="text" name="ingresos" value="<?= $cliente->ingresos ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Trabajadores</label>
					<input class="form-control" type="text" name="trabajadores" value="<?= $cliente->trabajadores ?>">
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