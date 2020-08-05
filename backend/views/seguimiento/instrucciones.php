<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

// $this->registerJsFile('@web/js/seguimiento/instrucciones.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Instrucciones';

$this->params['breadcrumbs'][] = 'Seguimiento de objetivos';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'seguimiento/instrucciones';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<form action="editar-instrucciones" method="post">
			<div class="row">
				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Objetivo</label>
					<textarea class="form-control" name="obj"><?= $instrucciones->objetivo ?></textarea>
				</div>

				<div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Indicador</label>
					<textarea class="form-control" name="ind"><?= $instrucciones->indicador ?></textarea>
				</div>

        <div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Meta</label>
					<textarea class="form-control" name="meta"><?= $instrucciones->meta ?></textarea>
				</div>

        <div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Meses</label>
					<textarea class="form-control" name="mes"><?= $instrucciones->mes ?></textarea>
				</div>

        <div class="form-group col-lg-12">
					<label class="col-form-label form-control-label">Total</label>
					<textarea class="form-control" name="total"><?= $instrucciones->total ?></textarea>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<button type="submit" class="btn btn-success" name="editar">Guardar</button>
				</div>
			</div>
		</form>
	</div>
</div>
