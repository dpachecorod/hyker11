<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/motor/editar_indicador.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar indicador';

$this->params['breadcrumbs'][] = 'Áreas';
$this->params['breadcrumbs'][] = $area->nombre;
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/areas';
$this->params['ruta_breadcrumbs'][] = 'motor/indicadores?id='.$area->id;
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?= $indicador->nombre ?>">
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<input type="hidden" name="id_area" value="<?= $area->id ?>">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>