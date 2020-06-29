<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/analisis/secciones.js', ['depends' => [\yii\web\JqueryAsset::className()]]);


$this->title = 'Secciones';

$this->params['breadcrumbs'][] = 'Análisis del entorno';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'analisis/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<?php $form = ActiveForm::begin(['action' => ['analisis/secciones'], 'enableClientScript' => false]); ?>
	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-users"></i> <span><?= $entorno_1->nombre ?></span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Preguntas</label>
					<textarea class="form-control" name="preguntas[1]"><?= $entorno_1->preguntas ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones</label>
					<textarea class="form-control" name="instrucciones[1]"><?= $entorno_1->instrucciones ?></textarea>
				</div>
			</div>
	  	</div>
	</div>

	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-usd"></i> <span><?= $entorno_2->nombre ?></span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Preguntas</label>
					<textarea class="form-control" name="preguntas[2]"><?= $entorno_2->preguntas ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones</label>
					<textarea class="form-control" name="instrucciones[2]"><?= $entorno_2->instrucciones ?></textarea>
				</div>
			</div>
	  	</div>
	</div>

	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-mobile"></i> <span><?= $entorno_3->nombre ?></span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Preguntas</label>
					<textarea class="form-control" name="preguntas[3]"><?= $entorno_3->preguntas ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones</label>
					<textarea class="form-control" name="instrucciones[3]"><?= $entorno_3->instrucciones ?></textarea>
				</div>
			</div>
	  	</div>
	</div>

	<div class="card">
		<div class="card-header">
			<div class="card-title">
				<i class="fa fa-industry"></i> <span><?= $entorno_4->nombre ?></span>
		  	</div>
	  	</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Preguntas</label>
					<textarea class="form-control" name="preguntas[4]"><?= $entorno_4->preguntas ?></textarea>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Instrucciones</label>
					<textarea class="form-control" name="instrucciones[4]"><?= $entorno_4->instrucciones ?></textarea>
				</div>
			</div>
	  	</div>
	</div>

	<div class="row">
		<div class="form-group text-right col-lg-12">
			<?php if(isset($session['permisos'][58])){ ?>
				<button type="submit" id="guardar-instrucciones" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
			<?php } ?>
		</div>
	</div>
<?php ActiveForm::end(); ?>
