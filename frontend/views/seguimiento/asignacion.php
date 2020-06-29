<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/plantilla_2/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css');
$this->registerCssFile('@web/css/seguimiento/asignacion.css');

$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/moment.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/seguimiento/asignacion.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetObjetivos = ListView::begin([
    'dataProvider' => $objetivosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_objetivo',
    'viewParams' => [
    	'usuarios' => $usuarios,
    	'planeacion' => $planeacion,
    	'planeacion_meses' => $planeacion_meses,
    ],
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Objetivo {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

// $this->title = 'Objetivos estratégicos';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="header1" value="">

<input type="hidden" id="maximo_meses" value="<?= count($planeacion_meses) ?>">
<?php $form = ActiveForm::begin(['action' => ['seguimiento/guardar-asignacion'], 'enableClientScript' => false]); ?>
	<div class="card main_card">
		<div class="table-responsive">
			<table class="table table-hover">
				<thead>
					<tr>
						<th scope="col" id="columna_objetivo" class="<?= $planeacion->visibilidad_objetivos == '0' ? 'columna_objetivo_expandida' : 'columna_objetivo_compresa' ?>">Objetivo</th>
						<th scope="col" class="columna_indicador">Indicador y responsable</th>
						<th scope="col" id="columna_meta" class="<?= $planeacion->visibilidad_objetivos == '0' ? 'columna_compresa' : 'columna_expandida' ?>">Meta global</th>
						<?php
							$meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
							foreach ($planeacion_meses as $planeacion_mes) { ?>
								<th scope="col" class="columna_mes"><?= $meses[$planeacion_mes->mes].' - '.$planeacion_mes->ano ?></th>
						<?php } ?>
						<th scope="col" class="columna_mes">Total</th>
					</tr>
				</thead>
				<tbody>
					<?= $widgetObjetivos->renderItems(); ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12 text-right">
			<input type="hidden" id="visibilidad_objetivos" name="visibilidad_objetivos" value="<?= $planeacion->visibilidad_objetivos ?>">
			<a href="<?= Url::to(['seguimiento/calendario']) ?>" class="btn btn-primary waves-effect waves-light m-1"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
			<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
		</div>
	</div>
<?php ActiveForm::end(); ?>

<!--Nueva Modal -->
<div class="modal fade" id="modalNuevaRespuesta">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 id="titulo_modal" class="modal-title text-white">Configurar regla</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card p-3">
					<div class="row" id="contenedor_origen">
						<div class="col-md-12">
							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Orígen del valor</label>
								<select class="form-control" id="origen_valor">
									<option value="0">Manual</option>
									<option value="1">Sumatoria</option>
									<option value="2">Promedio</option>
								</select>
							</div>
						</div>
					</div>
					<div id="contenedor_tipo_1_2" class="row">
						<div class="col-lg-4">
							<div class="form-group">
								<div class="card bg-danger">
									<div class="card-body text-center p-1">
										<span class="text-white">Grave</span>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Inicio</label>
								<input type="text" class="form-control" id="inicio_g">
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Fin</label>
								<input type="text" class="form-control" id="fin_g">
							</div>
						</div>

						<div class="col-lg-4">
							<div class="form-group">
								<div class="card bg-warning">
									<div class="card-body text-center p-1">
										<span class="text-white">Regular</span>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Inicio</label>
								<input type="text" class="form-control" id="inicio_r">
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Fin</label>
								<input type="text" class="form-control" id="fin_r">
							</div>
						</div>

						<div class="col-lg-4">
							<div class="form-group">
								<div class="card bg-success">
									<div class="card-body text-center p-1">
										<span class="text-white">Excelente</span>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Inicio</label>
								<input type="text" class="form-control" id="inicio_e">
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Fin</label>
								<input type="text" class="form-control" id="fin_e">
							</div>
						</div>
					</div>

					<div id="contenedor_tipo_3" class="row">
						<div class="col-lg-6">
							<div class="form-group">
								<div class="card bg-danger">
									<div class="card-body text-center p-1">
										<span class="text-white">Rojo</span>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Valor</label>
								<select class="form-control" id="valor_rojo">
									<option value="1">Si</option>
									<option value="2">No</option>
								</select>
							</div>
						</div>

						<div class="col-lg-6">
							<div class="form-group">
								<div class="card bg-success">
									<div class="card-body text-center p-1">
										<span class="text-white">Verde</span>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label class="col-form-label form-control-label fuente_cabezal_input">Valor</label>
								<select class="form-control" id="valor_verde">
									<option value="2">No</option>
									<option value="1">Si</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<input type="hidden" id="no_aplica" value="0">
				<input type="hidden" id="mes_elegido" value="0">
				<input type="hidden" id="ano_elegido" value="0">
				<input type="hidden" id="id_objetivo_elegido" value="0">
				<button id="btn_no_aplica" type="button" class="btn btn-danger"><i class="fa fa-ban"></i> No aplica</button>
				<button id="btn_copiar_reglas" type="button" class="btn btn-primary"><i class="fa fa-copy"></i> Copiar</button>
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<button id="btn_guardar_reglas" type="button" class="btn btn-success"><i class="fa fa-check-square-o"></i> Guardar</button>
			</div>
		</div>
	</div>
</div>
<!--Nueva Modal -->
