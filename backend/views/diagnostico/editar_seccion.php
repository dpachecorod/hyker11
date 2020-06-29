<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/diagnostico/editar_seccion.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar sección';

$this->params['breadcrumbs'][] = 'Diagnostico empresarial';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'diagnostico/index';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $seccion->nombre ?>">
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Descripción</label>
					<textarea class="form-control" name="descripcion" rows="3"><?= $seccion->descripcion ?></textarea>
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