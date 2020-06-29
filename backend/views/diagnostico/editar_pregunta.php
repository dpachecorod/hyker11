<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla/plugins/switchery/css/switchery.min.css');

$this->registerJsFile('@web/plantilla/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/diagnostico/nueva_pregunta.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Editar pregunta';

$this->params['breadcrumbs'][] = 'Diagnóstico empresarial';
$this->params['breadcrumbs'][] = $seccion->nombre;
$this->params['breadcrumbs'][] = 'Preguntas';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'diagnostico/index';
$this->params['ruta_breadcrumbs'][] = 'diagnostico/index';
$this->params['ruta_breadcrumbs'][] = 'diagnostico/preguntas-seccion?id='.$seccion->id;
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-9">
					<label class="col-form-label form-control-label">Descripción</label>
					<textarea class="form-control" name="descripcion" rows="2"><?= $pregunta->descripcion ?></textarea>
				</div>
				<div class="form-group col-lg-3 text-center">
					<label class="col-form-label form-control-label">Pregunta insignia</label><br>
					<input type="checkbox" name="insignia" class="js-switch" data-color="#02ba5a" data-secondary-color="#eb5076"<?= $pregunta->insignia == '1' ? ' checked' : '' ?>/>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Favorable</label>
					<textarea class="form-control" name="favorable" rows="3"><?= $pregunta->favorable ?></textarea>
				</div>
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Desfavorable</label>
					<textarea class="form-control" name="desfavorable" rows="3"><?= $pregunta->desfavorable ?></textarea>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<input type="hidden" name="id_seccion" value="<?= $seccion->id ?>">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>