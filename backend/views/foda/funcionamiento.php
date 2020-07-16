<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/foda/funcionamiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetConfiguracion = ListView::begin([
    'dataProvider' => $configuracionDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_configuracion',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Rango {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetSectores = ListView::begin([
    'dataProvider' => $sectoresDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_sector',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Sector {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Funcionamiento';

$this->params['breadcrumbs'][] = 'FODA';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'foda/index';
$this->params['ruta_breadcrumbs'][] = '';

?>
<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-sliders"></i> <span>Parámetros de amenazas y oportunidades</span>
	  	</div>
  	</div>
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['foda/guardar-parametros'], 'enableClientScript' => false]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Valor mínimo de indice de riesgo</label>
					<input type="text" class="form-control" id="min_riesgo" name="min_riesgo" value="<?= $parametros_foda->min_riesgo ?>" />
				</div>

				<div class="form-group text-center col-lg-6">
          <?php if(isset($session['permisos'][60])){ ?>
						      <button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>

<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-building"></i> <span>Rangos por tipo de empresa</span>
	  	</div>
  	</div>
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset">Nombre</th>
  				<th scope="col" class="white_space_unset">Favorable min.</th>
  				<th scope="col" class="white_space_unset">Favorable max.</th>
  				<th scope="col" class="white_space_unset">Desfavorable min.</th>
  				<th scope="col" class="white_space_unset">Desfavorable max.</th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetConfiguracion->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-bar-chart"></i> <span>Áreas del FODA</span>
	  	</div>
  	</div>
	<table class="table table-hover">
		<thead>
			<tr>
				<th scope="col" class="white_space_unset">Nombre</th>
				<th scope="col" class="white_space_unset">Color</th>
				<th scope="col" class="white_space_unset">Icono</th>
				<th scope="col" class="white_space_unset"></th>
			</tr>
		</thead>
		<tbody>
			<?= $widgetAreas->renderItems(); ?>
		</tbody>
	</table>
</div>

<div class="card">
	<div class="card-header">
		<div class="card-title">
			<i class="fa fa-briefcase"></i> <span>Sectores empresariales</span>
	  	</div>
  	</div>
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset">Nombre</th>
  				<th scope="col" class="white_space_unset">Ingresos</th>
  				<th scope="col" class="white_space_unset">Trabajadores</th>
  				<th scope="col" class="white_space_unset">Diagnostico</th>
  				<th scope="col" class="white_space_unset">Rango micro</th>
  				<th scope="col" class="white_space_unset">Rango pequeña</th>
  				<th scope="col" class="white_space_unset">Rango mediana</th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetSectores->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Editar configuracion Modal -->
<div class="modal fade" id="modalEditarConfiguracion">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-configuracion'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h4 id="header_configuracion" class="modal-title text-white">Editar rango</h4>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Favorable mínimo</label>
									<input type="text" class="form-control" id="min_f" name="min_f" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Favorable máximo</label>
									<input type="text" class="form-control" id="max_f" name="max_f" value="" />
								</div>
							</div>

							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Desfavorable mínimo</label>
									<input type="text" class="form-control" id="min_d" name="min_d" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Desfavorable máximo</label>
									<input type="text" class="form-control" id="max_d" name="max_d" value="" />
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" id="id_configuracion" name="id" value="">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Editar configuracion Modal -->

<!--Editar configuracion Modal -->
<div class="modal fade" id="modalEditarArea">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-area'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h4 id="header_area" class="modal-title text-white">Editar área</h4>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Icono</label>
									<input type="text" class="form-control" id="icono" name="icono" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Color</label>
									<input type="text" class="form-control" id="color" name="color" value="" />
								</div>
							</div>

							<div class="row">
								<div class="form-group col-lg-12">
									<label class="col-form-label form-control-label">Explicación principal</label>
									<textarea class="form-control" id="explicacion_2" name="explicacion_2" rows="3"></textarea>
								</div>
							</div>

							<div class="row">
								<div class="form-group col-lg-12">
									<label class="col-form-label form-control-label">Explicación de información previa</label>
									<textarea class="form-control" id="explicacion_1" name="explicacion_1" rows="3"></textarea>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" id="id_area" name="id" value="">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Editar configuracion Modal -->

<!--Editar configuracion Modal -->
<div class="modal fade" id="modalEditarSector">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-sector'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h4 id="header_sector" class="modal-title text-white">Editar sector</h4>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="form-group col-lg-4">
									<label class="col-form-label form-control-label">Ingresos</label>
									<input type="text" class="form-control" id="ingresos" name="ingresos" value="" />
								</div>
								<div class="form-group col-lg-4">
									<label class="col-form-label form-control-label">Trabajadores</label>
									<input type="text" class="form-control" id="trabajadores" name="trabajadores" value="" />
								</div>
								<div class="form-group col-lg-4">
									<label class="col-form-label form-control-label">Diagnóstico</label>
									<input type="text" class="form-control" id="diagnostico" name="diagnostico" value="" />
								</div>
							</div>
							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Micro mínimo</label>
									<input type="text" class="form-control" id="mi_min" name="mi_min" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Micro máximo</label>
									<input type="text" class="form-control" id="mi_max" name="mi_max" value="" />
								</div>
							</div>

							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Pequeña mínimo</label>
									<input type="text" class="form-control" id="pe_min" name="pe_min" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Pequeña máximo</label>
									<input type="text" class="form-control" id="pe_max" name="pe_max" value="" />
								</div>
							</div>

							<div class="row">
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Mediana mínimo</label>
									<input type="text" class="form-control" id="me_min" name="me_min" value="" />
								</div>
								<div class="form-group col-lg-6">
									<label class="col-form-label form-control-label">Mediana máximo</label>
									<input type="text" class="form-control" id="me_max" name="me_max" value="" />
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" id="id_sector" name="id" value="">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button type="submit" class="btn btn-success"><i class="fa fa-check-square-o"></i>Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Editar configuracion Modal -->
