<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/plantilla_2/plugins/switchery/css/switchery.min.css');
$this->registerCssFile('@web/css/foda/panel.css');

$this->registerJsFile('@web/plantilla_2/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/foda/panel.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Panel';
//
// $this->params['breadcrumbs'][] = 'FODA';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'foda/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="seccion_elegida" value="<?= $seccion ?>">
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row mb-4 main_row">
	<div class="col-sm-12">
		<div class="alert alert-outline-warning alert-dismissible mb-0 fondo_blanco" role="alert">
		   	<button type="button" class="close" data-dismiss="alert">&times;</button>
			<div class="alert-icon">
			 	<i class="fa fa-exclamation-triangle"></i>
			</div>
			<div class="alert-message letra_negra">
			  	<span>Al dar click sobre cada uno de los cuadrantes del FODA, podrás interactuar con el panel que se desplegara del lado derecho.</span>
			</div>
	  	</div>
	</div>
</div>

<div class="row">
	<div id="area_foda" class="col-lg-12">
		<div class="card mb-0" style="background-image: url('<?= Url::to("@web/images/logo_color_wbk.png") ?>'); background-repeat: no-repeat; background-position: 50% 50%;">
			<div class="card-body p-0">
				<div class="row">
					<?php foreach ($areas as $key_area => $area) { if ($key_area >= 2) continue; ?>
						<div class="col-6 <?= ($key_area + 1) % 2 == 0 ? 'pl-0' : 'pr-0' ?>">
							<div id="contenedor_area_<?= $area->id ?>" class="card mb-0 contenedor_area" style="background-color: rgb(<?= $area->color ?>,0.5) !important;">
								<div id="area_<?= $area->id ?>" class="card-body area_btn">
									<div class="">
										<h4 class="mb-0"><?= $area->nombre ?> <span class="float-right"><i class="fa <?= $area->icono ?>"></i></span></h4>
									</div>
									<div class="text-center font-weight-bold fuente_foda">
										<?= substr($area->nombre, 0, 1) ?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
					
				<div class="row">
					<?php foreach ($areas as $key_area => $area) { if ($key_area <= 1) continue; ?>
						<div class="col-6 <?= ($key_area + 1) % 2 == 0 ? 'pl-0' : 'pr-0' ?>">
							<div id="contenedor_area_<?= $area->id ?>" class="card mb-0 contenedor_area" style="background-color: rgb(<?= $area->color ?>,0.5) !important;">
								<div id="area_<?= $area->id ?>" class="card-body area_btn">
									<div class="">
										<h4 class="mb-0"><?= $area->nombre ?> <span class="float-right"><i class="fa <?= $area->icono ?>"></i></span></h4>
									</div>
									<div class="text-center font-weight-bold fuente_foda">
										<?= substr($area->nombre, 0, 1) ?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
	<div id="area_detalle" class="col-lg-4 d-none">
		<div id="contenido_area_foda" class="card mb-0">
			<div class="card-body">
				<div class="">
					<h4 id="encabezado_area_foda" class="mb-0"></h4>
				</div>
				<div class="row">
					<div class="col-lg-6 text-center">
		             	<p id="total_area_foda" class="mt-4">Total de </p>
		             	<h4 id="numero_area_foda" class="mb-0"></h4>
	             	</div>
             		<div class="col-lg-6 text-center">
		             	<a id="btn_editar" href="javascript:void(0);" onclick="abrirExplicacionEditar();" class="btn btn-warning waves-effect waves-light m-1 centrado_vertical">Editar</a>
	             	</div>
             	</div>
			</div>
			<table class="table">
				<tbody id="tbody_tabla_resto_foda">
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="col-lg-12 diagnostico_2btn">
  <div class="btn-group float-sm-right mr-1">
    <form action="sig-seccion" method="post">
      <!-- <a href='/competencias/instrucciones' class="btn btn-primary a_icon"> Siguiente sección <i class="icon-arrow-right-circle icons"></i></a> -->
      <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-foda" <?= $bandera == 4 ? 'enabled' : 'disabled' ?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
    </form>
  </div>
</div>

<!--Aviso Modal -->
<div class="modal fade" id="modalAviso">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 id="titulo_aviso" class="modal-title text-white"></h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p id="contenido_aviso" class="text-justify"></p>
				<div class="form-group">
					<label class="col-form-label form-control-label">Ocultar explicación</label>
					<div>
						<input type="checkbox" id="ocultar_explicacion" name="ocultar_explicacion" class="js-switch" data-color="#02ba5a" data-secondary-color="#eb5076"/>
					</div>
              	</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" onclick="cerrarModalAv()" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_avanzar_aviso" href="javascript:void(0)" class="btn btn-success"><i class="fa fa-check"></i> Entendido</a>
				<input type="hidden" id="valor_ocultar_aviso" value="0">
				<input type="hidden" id="tipo_ocultar_aviso" value="0">
			</div>
		</div>
	</div>
</div>
<!--Aviso Modal -->

<!--Eleccion fortalezas Modal -->
<div class="modal fade" id="modal1Eleccion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-previa'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_eleccion_1" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th id="th_eleccion_1" scope="col" class="borde_resaltado"></th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_eleccion_1">

						</tbody>
					</table>
				</div>
				<div class="">
					<input type="hidden" id="id_area_eleccion_1" name="id_area">
					<input type="hidden" name="seccion" value="1">
					<a id="btn_no_hubo_1" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDui('1');"><i class="fa fa-check"></i> Añadir nuevas respuestas</a>
					<a id="btn_ver_explicacion_1_1" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionDescartadas('1', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Eleccion fortalezas Modal -->

<!--Eleccion oportunidades Modal -->
<div class="modal fade" id="modal2Eleccion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-previa'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_eleccion_2" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th id="th_eleccion_2" scope="col" class="borde_resaltado"></th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_eleccion_2">

						</tbody>
					</table>
				</div>
				<div class="">
					<input type="hidden" id="id_area_eleccion_2" name="id_area">
					<input type="hidden" name="seccion" value="2">
					<a id="btn_no_hubo_2" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDui('2');"><i class="fa fa-check"></i> Añadir nuevas respuestas</a>
					<a id="btn_ver_explicacion_1_2" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionDescartadas('2', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Eleccion oportunidades Modal -->

<!--Eleccion debilidades Modal -->
<div class="modal fade" id="modal3Eleccion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-previa'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_eleccion_3" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th id="th_eleccion_3" scope="col" class="borde_resaltado"></th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_eleccion_3">

						</tbody>
					</table>
				</div>
				<div class="">
					<input type="hidden" id="id_area_eleccion_3" name="id_area">
					<input type="hidden" name="seccion" value="3">
					<a id="btn_no_hubo_3" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDui('3');"><i class="fa fa-check"></i> Añadir nuevas respuestas</a>
					<a id="btn_ver_explicacion_1_3" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionDescartadas('3', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Eleccion debilidades Modal -->

<!--Eleccion amenazas Modal -->
<div class="modal fade" id="modal4Eleccion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-previa'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_eleccion_4" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th id="th_eleccion_4" scope="col" class="borde_resaltado"></th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_eleccion_4">

						</tbody>
					</table>
				</div>
				<div class="">
					<input type="hidden" id="id_area_eleccion_4" name="id_area">
					<input type="hidden" name="seccion" value="4">
					<a id="btn_no_hubo_4" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDui('4');"><i class="fa fa-check"></i> Añadir nuevas respuestas</a>
					<a id="btn_ver_explicacion_1_4" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionDescartadas('4', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Eleccion amenazas Modal -->

<!--Configuracion fortalezas Modal -->
<div class="modal fade" id="modal1Configuracion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-configuracion'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_configuracion_1" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th scope="col" class="borde_resaltado">Respuesta</th>
								<th scope="col" class="borde_resaltado">Canvas</th>
								<th scope="col" class="borde_resaltado">BSC</th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_configuracion_1">

						</tbody>
					</table>
				</div>
				<div class="">
					<a id="btn_ver_explicacion_2_1" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionEditar('1', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<a id="btn_descartadas_1" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDescartadas('1', '0');"><i class="fa fa-times"></i> </a>
					<a id="btn_nueva_1" href="javascript:void(0);" class="btn btn-primary" onclick="nuevaOpcion('1');"><i class="fa fa-check"></i> Nueva respuesta</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Configuracion fortalezas Modal -->

<!--Configuracion oportunidades Modal -->
<div class="modal fade" id="modal2Configuracion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-configuracion'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_configuracion_2" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th scope="col" class="borde_resaltado col_50">Respuesta</th>
								<th scope="col" class="borde_resaltado col_20">Canvas</th>
								<th scope="col" class="borde_resaltado col_20">BSC</th>
								<th scope="col" class="borde_resaltado col_10"></th>
							</tr>
						</thead>
						<tbody id="tbody_configuracion_2">

						</tbody>
					</table>
				</div>
				<div class="">
					<a id="btn_ver_explicacion_2_2" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionEditar('2', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<a id="btn_descartadas_2" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDescartadas('2', '0');"><i class="fa fa-times"></i> </a>
					<a id="btn_nueva_2" href="javascript:void(0);" class="btn btn-primary" onclick="nuevaOpcion('2');"><i class="fa fa-check"></i> Nueva respuesta</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Configuracion oportunidades Modal -->

<!--Configuracion debilidades Modal -->
<div class="modal fade" id="modal3Configuracion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-configuracion'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_configuracion_3" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th scope="col" class="borde_resaltado">Respuesta</th>
								<th scope="col" class="borde_resaltado">Canvas</th>
								<th scope="col" class="borde_resaltado">BSC</th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_configuracion_3">

						</tbody>
					</table>
				</div>
				<div class="">
					<a id="btn_ver_explicacion_2_3" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionEditar('3', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<a id="btn_descartadas_3" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDescartadas('3', '0');"><i class="fa fa-times"></i> </a>
					<a id="btn_nueva_3" href="javascript:void(0);" class="btn btn-primary" onclick="nuevaOpcion('3');"><i class="fa fa-check"></i> Nueva respuesta</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Configuracion debilidades Modal -->

<!--Configuracion amenazas Modal -->
<div class="modal fade" id="modal4Configuracion">
	<div class="modal-dialog modal-xl">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['foda/guardar-configuracion'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_configuracion_4" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_foda_respuestas">
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th scope="col" class="borde_resaltado">Respuesta</th>
								<th scope="col" class="borde_resaltado">Canvas</th>
								<th scope="col" class="borde_resaltado">BSC</th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_configuracion_4">

						</tbody>
					</table>
				</div>
				<div class="">
					<a id="btn_ver_explicacion_2_4" href="javascript:void(0);" class="btn btn-primary" onclick="abrirExplicacionEditar('4', '1');"><i class="fa fa-check"></i> Mostrar explicación</a>
					<a id="btn_descartadas_4" href="javascript:void(0);" class="btn btn-warning" onclick="abrirExplicacionDescartadas('4', '0');"><i class="fa fa-times"></i> </a>
					<a id="btn_nueva_4" href="javascript:void(0);" class="btn btn-primary" onclick="nuevaOpcion('4');"><i class="fa fa-check"></i> Nueva respuesta</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Configuracion amenazas Modal -->
