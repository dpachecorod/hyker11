<?php

use yii\helpers\Url;
use common\models\RespuestasFoda;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

use common\models\RespuestasObjetivosFoda;
use common\models\RespuestasObjetivos;
use common\models\PerspectivasAnalisis;

$this->registerCssFile('@web/css/objetivos/desarrollo.css');

$this->registerJsFile('@web/plantilla_2/js/jquery-ui.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/drag-arrange/drag-arrange.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connections/jquery-timing.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connections/jquery.ui.touch-punch.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connections/jquery.connections.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/objetivos/desarrollo.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetCompetenciasArriba = ListView::begin([
    'dataProvider' => $arribaDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_competencia',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Competencia {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetCompetenciasAbajo = ListView::begin([
    'dataProvider' => $abajoDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_competencia',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Competencia {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

// $this->title = 'Objetivos estratégicos';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = '';

$usados_fortalezas = array();
$usados_debilidades = array();
$usados_oportunidades = array();
$usados_amenazas = array();

$usados_objetivos = array();

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

$contador_objetivos_trabajados = 0;

// echo "<pre>";
// print_r(\Yii::$app->user->getIdentity()->obtenerPlaneacion());
// exit();
?>

<input type="hidden" id="permitidos_objetivos_existentes" value="<?= $objetivos_permitidos->obtenerExistentes() ?>">
<input type="hidden" id="permitidos_objetivos_nuevos" value="<?= $objetivos_permitidos->obtenerNuevos() ?>">

<div class="row mt-3 main_row">
    <div class="col-12 col-lg-6 col-xl-4">
      	<div class="card">
      		<div class="card-body">
          		<p class="mb-0 font-weight-bold">Misión <span class="float-right badge badge-warning">a 5 años</span></p>
           		<p class="mb-0 mt-2 small-font"><?= $mision->mision ?></p>
        	</div>
      	</div>
 	</div>


 	<div class="col-12 col-lg-6 col-xl-4">
      	<div class="card">
      		<div class="card-body">
          		<p class="mb-0 font-weight-bold">Visión <span class="float-right badge badge-warning">a 5 años</span></p>
           		<p class="mb-0 mt-2 small-font"><?= $vision->vision ?></p>
        	</div>
      	</div>
 	</div>

 	<div class="col-12 col-lg-6 col-xl-4">
      	<div class="card">
      		<div class="card-body">
          		<p class="mb-0 font-weight-bold">Motor económico <span class="float-right badge badge-warning">Actual</span></p>
           		<p class="mb-0 mt-2 small-font"><?= $motor->descripcion ?></p>
        	</div>
      	</div>
 	</div>
</div><!--End Row-->

<?php if($tipo_usuario == 2){ ?>
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<ul class="nav nav-tabs nav-tabs-info nav-justified">
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 11 && $regresar <= 18 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-2"><i class="icon-question"></i> <span class="hidden-xs">Formular objetivos</span></a>
						</li>
            			<li class="nav-item">
							<a class="nav-link<?= $regresar >= 19 && $regresar <= 19 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-3"><i class="icon-note"></i> <span class="hidden-xs">Definir objetivos</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 20 && $regresar <= 20 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-4"><i class="icon-chart"></i> <span class="hidden-xs">Mapa estratégico</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 21 && $regresar <= 21 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-5"><i class="icon-grid"></i> <span class="hidden-xs">Objetivos en canvas</span></a>
						</li>
					</ul>

					<!-- Tab panes -->
					<div class="tab-content">
						<div id="seccion-2" class="container tab-pane active">

							<div id="seccionFormular">
                <!-- ****** FORMULARIO PARA USUARIOS = COL -->
								<?php $form = ActiveForm::begin(['action' => ['objetivos/modificar-objetivos'], 'enableClientScript' => false]); ?>
									<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_existentes_formular">
						                    <button type="button" class="btn btn-link text-white shadow-none<?= $regresar == 15 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_existentes_formular" aria-expanded="<?= $regresar == 15 ? 'true' : 'false' ?>" aria-controls="seccion_existentes_formular">
					                      		Formular objetivos estratégicos con contenido trabajado
						                    </button>
						                </div>
						                <div id="seccion_existentes_formular" class="collapse<?= $regresar == 15 ? ' show' : '' ?>" data-parent="#seccionFormular">
						                  	<div class="card-body bg-white">
					                  			<table class="table table-hover">
													<thead>
														<tr>
															<th scope="col" class="white_space_unset column_5">No.</th>
															<th scope="col" class="white_space_unset column_20">Hecho</th>
															<th scope="col" class="white_space_unset column_35">Objetivo</th>
															<th scope="col" class="white_space_unset column_20">Canvas</th>
															<th scope="col" class="white_space_unset column_20">BSC</th>
														</tr>
													</thead>
													<tbody>
						                  				<?php
						                  					foreach ($objetivos_trabajados_foda as $key_objetivo_trabajado_foda => $objetivo_trabajado_foda) {
					                  							$contador_objetivos_trabajados++;
				                  						?>
																<tr id="fila_objetivo_trabajado_foda_<?= $objetivo_trabajado_foda->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_foda->nombre ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]"><?= $objetivo_trabajado_foda->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_foda->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_foda->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>

						                  				<?php
					                  						foreach ($objetivos_trabajados_competencias as $key_objetivo_trabajado_competencia => $objetivo_trabajado_competencia) {
				                  								$contador_objetivos_trabajados++;
			                  							?>
																<tr id="fila_objetivo_trabajado_competencia_<?= $objetivo_trabajado_competencia->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_competencia->obtenerNombre() ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]"><?= $objetivo_trabajado_competencia->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_competencia->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_competencia->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>

						                  				<?php
						                  					foreach ($objetivos_trabajados_canvas as $key_objetivo_trabajado_canvas => $objetivo_trabajado_canvas) {
					                  							$contador_objetivos_trabajados++;
				                  						?>
																<tr id="fila_objetivo_trabajado_canvas_<?= $objetivo_trabajado_canvas->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_canvas->obtenerNombre() ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]"><?= $objetivo_trabajado_canvas->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_canvas->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_canvas->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>
													</tbody>
												</table>
						                  	</div>
						                </div>
					              	</div>

									<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_nuevas_formular">
					                    	<button type="button" class="btn btn-link text-white shadow-none<?= $regresar >= 11 && $regresar <= 14 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_nuevas_formular" aria-expanded="<?= $regresar >= 11 && $regresar <= 14 ? 'true' : 'false' ?>" aria-controls="seccion_nuevas_formular">
					                      		Formular nuevos objetivos
					                    	</button>
						                </div>

						                <div id="seccion_nuevas_formular" class="collapse<?= $regresar >= 11 && $regresar <= 14 ? ' show' : '' ?>" data-parent="#seccionFormular">
						                  	<div class="card-body bg-white">
												<div class="row">
												    <div class="col-lg-12">
												       <div class="card">
												            <div class="card-body">
												                <ul class="nav nav-pills nav-pills-dark nav-justified" role="tablist">
												                	<?php foreach ($opciones_perspectivas_ordenadas as $key_opcion => $opcion_perspectiva_ordenada) {
																		$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
																	?>
													                  	<li class="nav-item">
													                    	<a class="nav-link<?= $regresar == $key_opcion + 11 ? ' active' : '' ?>" data-toggle="pill" href="#area_formular_nuevo_<?= $opcion_perspectiva->id ?>" onclick="guardarRegresar(<?= $key_opcion + 11 ?>);"><span class="hidden-xs"><?= $opcion_perspectiva->nombre ?></span></a>
													                  	</li>
												                  	<?php } ?>
												                </ul>

												                <!-- Tab panes -->
												                <div class="tab-content">
												                	<?php foreach ($opciones_perspectivas_ordenadas as $key_opcion => $opcion_perspectiva_ordenada) {
																		$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
																	?>
													                  	<div id="area_formular_nuevo_<?= $opcion_perspectiva->id ?>" class="container tab-pane<?= $regresar == $key_opcion + 11 ? ' active' : '' ?>">
											                  				<div class="row mt-5">
																				<div class="col-md-12 text-right">
																					<button type="button" class="btn btn-primary waves-effect waves-light m-1" onclick="agregarNuevoObjetivo(<?= $opcion_perspectiva->id ?>);">Nuevo objetivo</button>
																				</div>
																			</div>

												                  			<table class="table table-hover">
																				<thead>
																					<tr>
																						<th scope="col" class="white_space_unset column_40">Objetivo</th>
																						<th scope="col" class="white_space_unset column_30">Canvas</th>
																						<th scope="col" class="white_space_unset column_20">BSC</th>
																						<th scope="col" class="white_space_unset column_10"></th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php foreach ($opcion_perspectiva->obtenerNuevosObjetivos() as $key_nuevo_objetivo => $nuevo_objetivo) { ?>
																						<tr id="fila_nuevo_objetivo_<?= $nuevo_objetivo->id ?>">
														                  					<td class="white_space_unset column_40">
														                  						<textarea class="form-control" name="objetivo_nuevo[]"><?= $nuevo_objetivo->objetivo ?></textarea>
														                  					</td>
														                  					<td class="white_space_unset column_30">
														                  						<select class="form-control single-select" name="id_area_canvas_nuevo[]">
																									<option value="0">Selecciona...</option>
																									<?php foreach ($opciones_canvas as $opcion_canvas) {
																										$selected = '';
																										if($opcion_canvas->id == $nuevo_objetivo->id_area_canvas){
																											$selected = ' selected';
																										} ?>
																										<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																									<?php } ?>
																								</select>
														                  					</td>
														                  					<td class="white_space_unset column_20"><?= $nuevo_objetivo->obtenerBSC() ?></td>
  																							<td class="white_space_unset column_10">
  																								<input type="hidden" name="ids_nuevo[]" value="<?= $nuevo_objetivo->id ?>">
  																								<button type="button" class="btn btn-danger waves-effect waves-light" onclick="eliminarNuevoObjetivo(<?= $nuevo_objetivo->id ?>);">
  																									<i class="fa fa-trash"></i>
  																								</button>
  																							</td>
																						</tr>
													                  				<?php } ?>
																				</tbody>
																			</table>
													                  	</div>
										                  			<?php } ?>
											                	</div>
												            </div>
												        </div>
												    </div>
												</div>
					                  		</div>
						                </div>
					              	</div>

					              	<div class="row mt-3">
										<div class="col-md-12 text-right">
					                      	<div class="btn-group float-sm">
						                        <input type="hidden" id="campo_regresar_seccion_2" name="regresar" value="<?= $regresar ?>">
	  											<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
					                      	</div>
										</div>
									</div>
		                      	<?php ActiveForm::end(); ?>
			              	</div>
						</div>

            			<div id="seccion-3" class="container tab-pane <?= $regresar >= 19 && $regresar <= 19 ? 'active' : 'fade' ?>">
							<?php foreach ($objetivos_totales as $key_objetivo => $objetivo) { ?>
								<div class="row">
									<div class="form-group col-lg-6">
										<label class="col-form-label form-control-label">Objetivo <?= $key_objetivo + 1 ?></label>
										<input type="text" value="<?= $objetivo->objetivo ?>" class="form-control" disabled />
									</div>

									<div class="form-group col-lg-6">
										<label class="col-form-label form-control-label">Definición <?= $key_objetivo + 1 ?></label>
										<textarea class="form-control" name="definicion[<?= $objetivo->id ?>]" disabled><?= $objetivo->definicion ?></textarea>
									</div>
								</div>
							<?php } ?>
						</div>
						<div id="seccion-4" class="container tab-pane <?= $regresar >= 20 && $regresar <= 20 ? 'active' : 'fade' ?>">
					        <!-- <div class="row text-right mb-3">
				        		<div class="col-md-12">
		  			          		<div class="icheck-material-warning icheck-inline">
					                	<input type="radio" id="check_directa" name="tipo_accion" value="1" checked>
						                <label for="check_directa">Directa</label>
					              	</div>
					              	<div class="icheck-material-warning icheck-inline">
						                <input type="radio" id="check_indirecta" name="tipo_accion" value="2">
						                <label for="check_indirecta">Indirecta</label>
					              	</div>
					              	<div class="icheck-material-danger icheck-inline">
						                <input type="radio" id="check_borrar" name="tipo_accion" value="3">
						                <label for="check_borrar">Borrar</label>
					              	</div>
			              		</div>
				      		</div> -->

							<?php foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
								$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
							?>
							 	<div class="row fila_bsc">
							 		<div class="col-md-3 row-title">
							 			<?= $opcion_perspectiva->nombre ?>
							 		</div>

							 		<div id="contenedor_bsc-<?= $opcion_perspectiva->id ?>" class="col-md-9 contenedor_bsc row">
							 			<?php foreach ($opcion_perspectiva->obtenerObjetivosOrdenados() as $objetivo) { ?>
							 				<div id="drag-<?= $objetivo->id ?>" class="cartridge col-md-3 objetivo_perspectiva_<?= $opcion_perspectiva->id ?>">
							 					<p><?= $objetivo->objetivo ?></p>
							 					<input type="hidden" name="objetivos[<?= $opcion_perspectiva->id ?>][]" value="<?= $objetivo->id ?>">
							 				</div>
					 					<?php } ?>
							 		</div>
							 	</div>
							<?php } ?>

							<div id="contenedor_relaciones">
								<?php foreach ($relaciones_objetivos as $relacion_objetivos) { ?>
									<input type="hidden" class="ob_drag-<?= $relacion_objetivos->id_origen ?> ob_drag-<?= $relacion_objetivos->id_destino ?>" name="relaciones[<?= $relacion_objetivos->tipo_relacion ?>][]" value="<?= $relacion_objetivos->id_origen ?>-<?= $relacion_objetivos->id_destino ?>">
								<?php } ?>
							</div>
						</div>
						<div id="seccion-5" class="container tab-pane <?= $regresar >= 21 && $regresar <= 21 ? 'active' : 'fade' ?>">
							<div class="row">
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_1->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-handshake-o fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_1" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_1->pregunta_fija ?></p>
												<?php foreach ($area_1->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_2->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-briefcase fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_2" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_2->pregunta_fija ?></p>
												<?php foreach ($area_2->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>

									<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_3->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-star fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_3" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_3->pregunta_fija ?></p>
												<?php foreach ($area_3->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-4 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_4->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-gift fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_4" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_4->pregunta_fija ?></p>
												<?php foreach ($area_4->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_5->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-heart fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_5" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_5->pregunta_fija ?></p>
												<?php foreach ($area_5->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>

									<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_6->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-truck fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_6" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_6->pregunta_fija ?></p>
												<?php foreach ($area_6->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_7->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-users fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_7" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_7->pregunta_fija ?></p>
												<?php foreach ($area_7->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							</div>
							<div class="row mt-3">
							    <div class="col-sm-12 col-md-6">
							  		<div class="card card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_8->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-file-text-o fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_8" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_8->pregunta_fija ?></p>
												<?php foreach ($area_8->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-6">
							  		<div class="card card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_9->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-money fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_9" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_9->pregunta_fija ?></p>
												<?php foreach ($area_9->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
              					<div class="col-md-12 text-right">
                					<form action="sig-seccion" method="post">
										<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-objetivos" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
									</form>
                  				</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php }else{ ?>
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<ul class="nav nav-tabs nav-tabs-info nav-justified">
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 0 && $regresar <= 10 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-1"><i class="icon-share"></i> <span class="hidden-xs">Selección y agrupación</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 11 && $regresar <= 18 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-2"><i class="icon-question"></i> <span class="hidden-xs">Formular objetivos</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 19 && $regresar <= 19 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-3"><i class="icon-note"></i> <span class="hidden-xs">Definir objetivos</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 20 && $regresar <= 20 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-4"><i class="icon-chart"></i> <span class="hidden-xs">Mapa estratégico</span></a>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= $regresar >= 21 && $regresar <= 21 ? ' active' : '' ?>" data-toggle="tab" href="#seccion-5"><i class="icon-grid"></i> <span class="hidden-xs">Objetivos en canvas</span></a>
						</li>
					</ul>

					<!-- Tab panes -->
					<div class="tab-content">
						<div id="seccion-1" class="container tab-pane <?= $regresar >= 0 && $regresar <= 10 ? 'active' : 'fade' ?>">
							<div class="row">
								<div class="col-md-3">
									<div class="tabs-vertical tabs-vertical-warning">
										<ul class="nav nav-tabs flex-column">
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar >= 1 && $regresar <= 2 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-1"><span class="hidden-xs">Fortalezas</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar >= 3 && $regresar <= 4 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-2"><span class="hidden-xs">Debilidades</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar >= 5 && $regresar <= 6 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-3"><span class="hidden-xs">Oportunidades</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar >= 7 && $regresar <= 8 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-4"><span class="hidden-xs">Amenazas</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar == 9 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-5"><span class="hidden-xs">Competencias centrales</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link py-4<?= $regresar == 10 ? ' active' : '' ?>" data-toggle="tab" href="#tabe-6"><span class="hidden-xs">Canvas futuro</span></a>
											</li>
										</ul>
									</div>
								</div>
								<div class="col-md-9">
									<!-- Tab panes -->
									<div class="tab-content">
										<div id="tabe-1" class="container tab-pane <?= $regresar >= 1 && $regresar <= 2 ? 'active' : 'fade' ?>">
											<div id="seleccionar_fortalezas"<?= $regresar != 2 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="agruparFortalezas();">Agrupar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_1">
															<h6 class="mt-3">¿Qué fortalezas tenemos que seguir trabajando para poder cumplir nuestra visión? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-1" aria-expanded="false" aria-controls="collapse-duda-1"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-1" class="collapse mb-3" data-parent="#contenedor_pregunta_1">
											                    Seleccionar todo el contenido previo de los ejercicios y buscar agrupar estrategicos.
											                </div>
														</div>
													</div>

													<div class="row">
														<?php foreach ($fortalezas as $fortaleza) { ?>
															<div class="col-md-6">
																<div class="icheck-material-primary">
																	<input type="checkbox" id="fortaleza_<?= $fortaleza->id ?>" name="elementos[]" value="<?= $fortaleza->id ?>" <?= $fortaleza->seleccionadaObjetivos() ? ' checked' : '' ?>/>
																	<label for="fortaleza_<?= $fortaleza->id ?>"><?= $fortaleza->contenido ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="1">
															<input type="hidden" name="regresar" value="3">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>

											<div id="agrupar_fortalezas"<?= $regresar == 2 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/agrupar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="seleccionarFortalezas();">Seleccionar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_2">
															<h6 class="mt-3">Instrucción: Dar clic en aquellas fortalezas que desea unir. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-2" aria-expanded="false" aria-controls="collapse-duda-2"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-2" class="collapse mb-3" data-parent="#contenedor_pregunta_2">
											                    Los check box cambiaran de color dependiendo las fortalezas a unir.
											                </div>
														</div>
													</div>

													<div class="row" id="contenedor_unir_fortalezas">
														<?php
															$clase_contador_fortalezas = 0;
															foreach ($fortalezas_elegidas as $fortaleza_elegida) {
																$clase_usar_fortaleza = '';
																if($fortaleza_elegida->id_par != '0'){
																	if(isset($usados_fortalezas[$fortaleza_elegida->id])){
																		$clase_usar_fortaleza = ' '.$usados_fortalezas[$fortaleza_elegida->id];
																	}else{
																		$usados_fortalezas[$fortaleza_elegida->id_par] = $colores_fortalezas[$clase_contador_fortalezas];
																		$clase_usar_fortaleza = ' '.$colores_fortalezas[$clase_contador_fortalezas];
																		$clase_contador_fortalezas++;
																	}
																}
														?>
															<div class="col-md-6">
																<div class="icheck-material-primary<?= $clase_usar_fortaleza ?>">
																	<input type="checkbox" id="fortaleza_elegida_<?= $fortaleza_elegida->id ?>" class="fortaleza_elegida" name="elementos[]" value="<?= $fortaleza_elegida->id ?>"<?= $fortaleza_elegida->id_par != '0' ? ' checked' : '' ?>/>
																	<label for="fortaleza_elegida_<?= $fortaleza_elegida->id ?>"><?= $fortaleza_elegida->nombre ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_3">
															<h6 class="mt-3">Nuevas fortalezas. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-3" aria-expanded="false" aria-controls="collapse-duda-3"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-3" class="collapse mb-3" data-parent="#contenedor_pregunta_3">
											                    Instrucción: Nombrar aquellas nuevas fortalezas creadas a partir de la unión de dos.
											                </div>
														</div>
													</div>

													<div id="contenedor_nuevas_fortalezas">
														<?php foreach ($fortalezas_nuevas as $fortaleza_nueva) {
															$fortaleza_hermana = RespuestasObjetivosFoda::findOne($fortaleza_nueva->id_padre);
															$clase_usar_fortaleza = '';

															if(isset($usados_fortalezas[$fortaleza_hermana->id])){
																$clase_usar_fortaleza = ' '.$usados_fortalezas[$fortaleza_hermana->id];
															}

															if(isset($usados_fortalezas[$fortaleza_hermana->id_par])){
																$clase_usar_fortaleza = ' '.$usados_fortalezas[$fortaleza_hermana->id_par];
															}


															?>
															<div class="row nueva_fortaleza" id="fila_fusion_<?= $fortaleza_hermana->id.'_'.$fortaleza_hermana->id_par ?>">
																<div class="form-group col-md-2">
																	<label class="col-form-label form-control-label">Color</label>
																	<div class="icheck-material-primary<?= $clase_usar_fortaleza ?>">
																		<input type="checkbox" id="dui_<?= $fortaleza_nueva->id_padre ?>" class="dui_check" value="0" checked/>
																		<input type="hidden" name="involucrados[]" value="<?= $fortaleza_hermana->id.'_'.$fortaleza_hermana->id_par ?>" checked/>
																		<label for="dui_<?= $fortaleza_nueva->id_padre ?>"></label>
																	</div>
																</div>

																<div class="form-group col-md-4">
																	<label class="col-form-label form-control-label">Nombre</label>
																	<input class="form-control" type="text" name="nombre[]" value="<?= $fortaleza_nueva->nombre ?>">
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">Canvas</label>
																	<select class="form-control single-select" name="id_area_canvas[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_canvas as $opcion_canvas) {
																			$selected = '';
																			if($opcion_canvas->id == $fortaleza_nueva->id_area_canvas){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">BSC</label>
																	<select class="form-control single-select" name="id_perspectiva[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																			$selected = '';
																			if($opcion_perspectiva->id == $fortaleza_nueva->id_perspectiva){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="1">
															<input type="hidden" name="regresar" value="3">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>
										</div>

										<div id="tabe-2" class="container tab-pane <?= $regresar >= 3 && $regresar <= 4 ? 'active' : 'fade' ?>">
											<div id="seleccionar_debilidades"<?= $regresar != 4 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="agruparDebilidades();">Agrupar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_4">
															<h6 class="mt-3">¿Qué debilidades tenemos que seguir trabajando para poder cumplir nuestra visión? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-4" aria-expanded="false" aria-controls="collapse-duda-4"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-4" class="collapse mb-3" data-parent="#contenedor_pregunta_4">
											                    Seleccionar todo el contenido previo de los ejercicios y buscar agrupar estrategicos.
											                </div>
														</div>
													</div>

													<div class="row">
														<?php foreach ($debilidades as $debilidad) { ?>
															<div class="col-md-6">
																<div class="icheck-material-primary">
																	<input type="checkbox" id="debilidad_<?= $debilidad->id ?>" name="elementos[]" value="<?= $debilidad->id ?>" <?= $debilidad->seleccionadaObjetivos() ? ' checked' : '' ?>/>
																	<label for="debilidad_<?= $debilidad->id ?>"><?= $debilidad->contenido ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="3">
															<input type="hidden" name="regresar" value="5">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>

											<div id="agrupar_debilidades"<?= $regresar == 4 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/agrupar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="seleccionarDebilidades();">Seleccionar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_5">
															<h6 class="mt-3">Instrucción: Dar clic en aquellas debilidades que desea unir. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-5" aria-expanded="false" aria-controls="collapse-duda-5"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-5" class="collapse mb-3" data-parent="#contenedor_pregunta_5">
											                    Los check box cambiaran de color dependiendo las debilidades a unir.
											                </div>
														</div>
													</div>

													<div class="row" id="contenedor_unir_debilidades">
														<?php
															$clase_contador_debilidades = 0;
															foreach ($debilidades_elegidas as $debilidad_elegida) {
																$clase_usar_debilidad = '';
																if($debilidad_elegida->id_par != '0'){
																	if(isset($usados_debilidades[$debilidad_elegida->id])){
																		$clase_usar_debilidad = ' '.$usados_debilidades[$debilidad_elegida->id];
																	}else{
																		$usados_debilidades[$debilidad_elegida->id_par] = $colores_debilidades[$clase_contador_debilidades];
																		$clase_usar_debilidad = ' '.$colores_debilidades[$clase_contador_debilidades];
																		$clase_contador_debilidades++;
																	}
																}
														?>
															<div class="col-md-6">
																<div class="icheck-material-primary<?= $clase_usar_debilidad ?>">
																	<input type="checkbox" id="debilidad_elegida_<?= $debilidad_elegida->id ?>" class="debilidad_elegida" name="elementos[]" value="<?= $debilidad_elegida->id ?>"<?= $debilidad_elegida->id_par != '0' ? ' checked' : '' ?>/>
																	<label for="debilidad_elegida_<?= $debilidad_elegida->id ?>"><?= $debilidad_elegida->nombre ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_6">
															<h6 class="mt-3">Nuevas debilidades. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-6" aria-expanded="false" aria-controls="collapse-duda-6"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-6" class="collapse mb-3" data-parent="#contenedor_pregunta_6">
											                    Instrucción: Nombrar aquellas nuevas debilidades creadas a partir de la unión de dos.
											                </div>
														</div>
													</div>

													<div id="contenedor_nuevas_debilidades">
														<?php foreach ($debilidades_nuevas as $debilidad_nueva) {
															$debilidad_hermana = RespuestasObjetivosFoda::findOne($debilidad_nueva->id_padre);
															$clase_usar_debilidad = '';

															if(isset($usados_debilidades[$debilidad_hermana->id])){
																$clase_usar_debilidad = ' '.$usados_debilidades[$debilidad_hermana->id];
															}

															if(isset($usados_debilidades[$debilidad_hermana->id_par])){
																$clase_usar_debilidad = ' '.$usados_debilidades[$debilidad_hermana->id_par];
															}


															?>
															<div class="row nueva_debilidad" id="fila_fusion_<?= $debilidad_hermana->id.'_'.$debilidad_hermana->id_par ?>">
																<div class="form-group col-md-2">
																	<label class="col-form-label form-control-label">Color</label>
																	<div class="icheck-material-primary<?= $clase_usar_debilidad ?>">
																		<input type="checkbox" id="dui_<?= $debilidad_nueva->id_padre ?>" class="dui_check" value="0" checked/>
																		<input type="hidden" name="involucrados[]" value="<?= $debilidad_hermana->id.'_'.$debilidad_hermana->id_par ?>" checked/>
																		<label for="dui_<?= $debilidad_nueva->id_padre ?>"></label>
																	</div>
																</div>

																<div class="form-group col-md-4">
																	<label class="col-form-label form-control-label">Nombre</label>
																	<input class="form-control" type="text" name="nombre[]" value="<?= $debilidad_nueva->nombre ?>">
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">Canvas</label>
																	<select class="form-control single-select" name="id_area_canvas[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_canvas as $opcion_canvas) {
																			$selected = '';
																			if($opcion_canvas->id == $debilidad_nueva->id_area_canvas){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">BSC</label>
																	<select class="form-control single-select" name="id_perspectiva[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																			$selected = '';
																			if($opcion_perspectiva->id == $debilidad_nueva->id_perspectiva){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="3">
															<input type="hidden" name="regresar" value="5">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>
										</div>

										<div id="tabe-3" class="container tab-pane <?= $regresar >= 5 && $regresar <= 6 ? 'active' : 'fade' ?>">
											<div id="seleccionar_oportunidades"<?= $regresar != 6 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="agruparOportunidades();">Agrupar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_7">
															<h6 class="mt-3">¿Qué oportunidades tenemos que seguir trabajando para poder cumplir nuestra visión? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-7" aria-expanded="false" aria-controls="collapse-duda-7"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-7" class="collapse mb-3" data-parent="#contenedor_pregunta_7">
											                    Seleccionar todo el contenido previo de los ejercicios y buscar agrupar estrategicos.
											                </div>
														</div>
													</div>

													<div class="row">
														<?php foreach ($oportunidades as $oportunidad) { ?>
															<div class="col-md-6">
																<div class="icheck-material-primary">
																	<input type="checkbox" id="oportunidad_<?= $oportunidad->id ?>" name="elementos[]" value="<?= $oportunidad->id ?>" <?= $oportunidad->seleccionadaObjetivos() ? ' checked' : '' ?>/>
																	<label for="oportunidad_<?= $oportunidad->id ?>"><?= $oportunidad->contenido ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="2">
															<input type="hidden" name="regresar" value="7">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>

											<div id="agrupar_oportunidades"<?= $regresar == 6 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/agrupar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="seleccionarOportunidades();">Seleccionar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_8">
															<h6 class="mt-3">Instrucción: Dar clic en aquellas oportunidades que desea unir. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-8" aria-expanded="false" aria-controls="collapse-duda-8"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-8" class="collapse mb-3" data-parent="#contenedor_pregunta_8">
											                    Los check box cambiaran de color dependiendo las oportunidades a unir.
											                </div>
														</div>
													</div>

													<div class="row" id="contenedor_unir_oportunidades">
														<?php
															$clase_contador_oportunidades = 0;
															foreach ($oportunidades_elegidas as $oportunidad_elegida) {
																$clase_usar_oportunidad = '';
																if($oportunidad_elegida->id_par != '0'){
																	if(isset($usados_oportunidades[$oportunidad_elegida->id])){
																		$clase_usar_oportunidad = ' '.$usados_oportunidades[$oportunidad_elegida->id];
																	}else{
																		$usados_oportunidades[$oportunidad_elegida->id_par] = $colores_oportunidades[$clase_contador_oportunidades];
																		$clase_usar_oportunidad = ' '.$colores_oportunidades[$clase_contador_oportunidades];
																		$clase_contador_oportunidades++;
																	}
																}
														?>
															<div class="col-md-6">
																<div class="icheck-material-primary<?= $clase_usar_oportunidad ?>">
																	<input type="checkbox" id="oportunidad_elegida_<?= $oportunidad_elegida->id ?>" class="oportunidad_elegida" name="elementos[]" value="<?= $oportunidad_elegida->id ?>"<?= $oportunidad_elegida->id_par != '0' ? ' checked' : '' ?>/>
																	<label for="oportunidad_elegida_<?= $oportunidad_elegida->id ?>"><?= $oportunidad_elegida->nombre ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_9">
															<h6 class="mt-3">Nuevas oportunidades. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-9" aria-expanded="false" aria-controls="collapse-duda-9"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-9" class="collapse mb-3" data-parent="#contenedor_pregunta_9">
											                    Instrucción: Nombrar aquellas nuevas oportunidades creadas a partir de la unión de dos.
											                </div>
														</div>
													</div>

													<div id="contenedor_nuevas_oportunidades">
														<?php foreach ($oportunidades_nuevas as $oportunidad_nueva) {
															$oportunidad_hermana = RespuestasObjetivosFoda::findOne($oportunidad_nueva->id_padre);
															$clase_usar_oportunidad = '';

															if(isset($usados_oportunidades[$oportunidad_hermana->id])){
																$clase_usar_oportunidad = ' '.$usados_oportunidades[$oportunidad_hermana->id];
															}

															if(isset($usados_oportunidades[$oportunidad_hermana->id_par])){
																$clase_usar_oportunidad = ' '.$usados_oportunidades[$oportunidad_hermana->id_par];
															}


															?>
															<div class="row nueva_oportunidad" id="fila_fusion_<?= $oportunidad_hermana->id.'_'.$oportunidad_hermana->id_par ?>">
																<div class="form-group col-md-2">
																	<label class="col-form-label form-control-label">Color</label>
																	<div class="icheck-material-primary<?= $clase_usar_oportunidad ?>">
																		<input type="checkbox" id="dui_<?= $oportunidad_nueva->id_padre ?>" class="dui_check" value="0" checked/>
																		<input type="hidden" name="involucrados[]" value="<?= $oportunidad_hermana->id.'_'.$oportunidad_hermana->id_par ?>"/>
																		<label for="dui_<?= $oportunidad_nueva->id_padre ?>"></label>
																	</div>
																</div>

																<div class="form-group col-md-4">
																	<label class="col-form-label form-control-label">Nombre</label>
																	<input class="form-control input_nombre" type="text" name="nombre[]" value="<?= $oportunidad_nueva->nombre ?>">
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">Canvas</label>
																	<select class="form-control single-select select_canvas" name="id_area_canvas[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_canvas as $opcion_canvas) {
																			$selected = '';
																			if($opcion_canvas->id == $oportunidad_nueva->id_area_canvas){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">BSC</label>
																	<select class="form-control single-select select_bsc" name="id_perspectiva[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																			$selected = '';
																			if($opcion_perspectiva->id == $oportunidad_nueva->id_perspectiva){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_10">
															<h6 class="mt-3">Convierta cada oportunidad en una acción especifica. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-10" aria-expanded="false" aria-controls="collapse-duda-10"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-10" class="collapse mb-3" data-parent="#contenedor_pregunta_10">
											                    Instrucción: Redacta la acción especifica de cada una de las oportunidades nuevas e individuales.
											                </div>
														</div>
													</div>

													<div id="contenedor_acciones_oportunidades">
														<?php foreach ($oportunidades_elegidas as $oportunidad_elegida) { ?>
															<?php if($oportunidad_elegida->id_par == '0'){ ?>
																<div id="fila_accion_<?= $oportunidad_elegida->id ?>" class="row mt-4">
																	<div class="col-md-5">
																		<p class="fuente_accion_especifica contenido_nombre"><?= $oportunidad_elegida->nombre ?></p>
																		<div class="row">
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">Canvas</label>
																				<label class="contenido_accion_especifica contenido_canvas"><?= $oportunidad_elegida->obtenerCanvas() ?></label>
																			</div>
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">BSC</label>
																				<label class="contenido_accion_especifica contenido_bsc"><?= $oportunidad_elegida->obtenerBSC() ?></label>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-7">
																		<textarea class="form-control" name="accion[]" placeholder="Acción especifica"><?= $oportunidad_elegida->accion ?></textarea>
																		<input type="hidden" name="id_referencia[]" value="<?= $oportunidad_elegida->id ?>"/>
																	</div>
																</div>
															<?php } ?>
														<?php } ?>
														<?php foreach ($oportunidades_nuevas as $oportunidad_nueva) {
															$oportunidad_hermana = RespuestasObjetivosFoda::findOne($oportunidad_nueva->id_padre);
														?>
																<div id="fila_accion_<?= $oportunidad_hermana->id.'_'.$oportunidad_hermana->id_par ?>" class="row mt-4">
																	<div class="col-md-5">
																		<p class="fuente_accion_especifica contenido_nombre"><?= $oportunidad_nueva->nombre ?></p>
																		<div class="row">
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">Canvas</label>
																				<label class="contenido_accion_especifica contenido_canvas"><?= $oportunidad_nueva->obtenerCanvas() ?></label>
																			</div>
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">BSC</label>
																				<label class="contenido_accion_especifica contenido_bsc"><?= $oportunidad_nueva->obtenerBSC() ?></label>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-7">
																		<textarea class="form-control" name="accion[]" placeholder="Acción especifica"><?= $oportunidad_nueva->accion ?></textarea>
																		<input type="hidden" name="id_referencia[]" value="<?= $oportunidad_hermana->id.'_'.$oportunidad_hermana->id_par ?>"/>
																	</div>
																</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="2">
															<input type="hidden" name="regresar" value="7">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>
										</div>

										<div id="tabe-4" class="container tab-pane <?= $regresar >= 7 && $regresar <= 8 ? 'active' : 'fade' ?>">
											<div id="seleccionar_amenazas"<?= $regresar != 8 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="agruparAmenazas();">Agrupar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_11">
															<h6 class="mt-3">¿Qué amenazas tenemos que seguir trabajando para poder cumplir nuestra visión? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-11" aria-expanded="false" aria-controls="collapse-duda-11"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-11" class="collapse mb-3" data-parent="#contenedor_pregunta_11">
											                    Seleccionar todo el contenido previo de los ejercicios y buscar agrupar estrategicos.
											                </div>
														</div>
													</div>

													<div class="row">
														<?php foreach ($amenazas as $amenaza) { ?>
															<div class="col-md-6">
																<div class="icheck-material-primary">
																	<input type="checkbox" id="amenaza_<?= $amenaza->id ?>" name="elementos[]" value="<?= $amenaza->id ?>" <?= $amenaza->seleccionadaObjetivos() ? ' checked' : '' ?>/>
																	<label for="amenaza_<?= $amenaza->id ?>"><?= $amenaza->contenido ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="4">
															<input type="hidden" name="regresar" value="9">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>

											<div id="agrupar_amenazas"<?= $regresar == 8 ? '' : ' class="d-none"' ?>>
												<?php $form = ActiveForm::begin(['action' => ['objetivos/agrupar-foda'], 'enableClientScript' => false]); ?>
													<div class="row">
														<div class="col-md-12 text-right">
															<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light m-1" onclick="seleccionarAmenazas();">Seleccionar</a>
														</div>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_12">
															<h6 class="mt-3">Instrucción: Dar clic en aquellas amenazas que desea unir. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-12" aria-expanded="false" aria-controls="collapse-duda-12"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-12" class="collapse mb-3" data-parent="#contenedor_pregunta_12">
											                    Los check box cambiaran de color dependiendo las amenazas a unir.
											                </div>
														</div>
													</div>

													<div class="row" id="contenedor_unir_amenazas">
														<?php
															$clase_contador_amenazas = 0;
															foreach ($amenazas_elegidas as $amenaza_elegida) {
																$clase_usar_amenaza = '';
																if($amenaza_elegida->id_par != '0'){
																	if(isset($usados_amenazas[$amenaza_elegida->id])){
																		$clase_usar_amenaza = ' '.$usados_amenazas[$amenaza_elegida->id];
																	}else{
																		$usados_amenazas[$amenaza_elegida->id_par] = $colores_amenazas[$clase_contador_amenazas];
																		$clase_usar_amenaza = ' '.$colores_amenazas[$clase_contador_amenazas];
																		$clase_contador_amenazas++;
																	}
																}
														?>
															<div class="col-md-6">
																<div class="icheck-material-primary<?= $clase_usar_amenaza ?>">
																	<input type="checkbox" id="amenaza_elegida_<?= $amenaza_elegida->id ?>" class="amenaza_elegida" name="elementos[]" value="<?= $amenaza_elegida->id ?>"<?= $amenaza_elegida->id_par != '0' ? ' checked' : '' ?>/>
																	<label for="amenaza_elegida_<?= $amenaza_elegida->id ?>"><?= $amenaza_elegida->nombre ?></label>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_13">
															<h6 class="mt-3">Nuevas amenazas. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-13" aria-expanded="false" aria-controls="collapse-duda-13"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-13" class="collapse mb-3" data-parent="#contenedor_pregunta_13">
											                    Instrucción: Nombrar aquellas nuevas amenazas creadas a partir de la unión de dos.
											                </div>
														</div>
													</div>

													<div id="contenedor_nuevas_amenazas">
														<?php foreach ($amenazas_nuevas as $amenaza_nueva) {
															$amenaza_hermana = RespuestasObjetivosFoda::findOne($amenaza_nueva->id_padre);
															$clase_usar_amenaza = '';

															if(isset($usados_amenazas[$amenaza_hermana->id])){
																$clase_usar_amenaza = ' '.$usados_amenazas[$amenaza_hermana->id];
															}

															if(isset($usados_amenazas[$amenaza_hermana->id_par])){
																$clase_usar_amenaza = ' '.$usados_amenazas[$amenaza_hermana->id_par];
															}


															?>
															<div class="row nueva_amenaza" id="fila_fusion_<?= $amenaza_hermana->id.'_'.$amenaza_hermana->id_par ?>">
																<div class="form-group col-md-2">
																	<label class="col-form-label form-control-label">Color</label>
																	<div class="icheck-material-primary<?= $clase_usar_amenaza ?>">
																		<input type="checkbox" id="dui_<?= $amenaza_nueva->id_padre ?>" class="dui_check" value="0" checked/>
																		<input type="hidden" name="involucrados[]" value="<?= $amenaza_hermana->id.'_'.$amenaza_hermana->id_par ?>"/>
																		<label for="dui_<?= $amenaza_nueva->id_padre ?>"></label>
																	</div>
																</div>

																<div class="form-group col-md-4">
																	<label class="col-form-label form-control-label">Nombre</label>
																	<input class="form-control input_nombre" type="text" name="nombre[]" value="<?= $amenaza_nueva->nombre ?>">
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">Canvas</label>
																	<select class="form-control single-select select_canvas" name="id_area_canvas[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_canvas as $opcion_canvas) {
																			$selected = '';
																			if($opcion_canvas->id == $amenaza_nueva->id_area_canvas){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>

																<div class="form-group col-md-3">
																	<label class="col-form-label form-control-label">BSC</label>
																	<select class="form-control single-select select_bsc" name="id_perspectiva[]">
																		<option value="0">Selecciona...</option>
																		<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																			$selected = '';
																			if($opcion_perspectiva->id == $amenaza_nueva->id_perspectiva){
																				$selected = ' selected';
																			} ?>
																			<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } ?>
													</div>

													<div class="row">
														<div class="col-md-12" id="contenedor_pregunta_14">
															<h6 class="mt-3">Convierta cada oportunidad en una acción especifica. <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-14" aria-expanded="false" aria-controls="collapse-duda-14"><i class="zmdi zmdi-help"></i></button></h6>
															<div id="collapse-duda-14" class="collapse mb-3" data-parent="#contenedor_pregunta_14">
											                    Instrucción: Redacta la acción especifica de cada una de las amenazas nuevas e individuales.
											                </div>
														</div>
													</div>

													<div id="contenedor_acciones_amenazas">
														<?php foreach ($amenazas_elegidas as $amenaza_elegida) { ?>
															<?php if($amenaza_elegida->id_par == '0'){ ?>
																<div id="fila_accion_<?= $amenaza_elegida->id ?>" class="row mt-4">
																	<div class="col-md-5">
																		<p class="fuente_accion_especifica contenido_nombre"><?= $amenaza_elegida->nombre ?></p>
																		<div class="row">
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">Canvas</label>
																				<label class="contenido_accion_especifica contenido_canvas"><?= $amenaza_elegida->obtenerCanvas() ?></label>
																			</div>
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">BSC</label>
																				<label class="contenido_accion_especifica contenido_bsc"><?= $amenaza_elegida->obtenerBSC() ?></label>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-7">
																		<textarea class="form-control" name="accion[]" placeholder="Acción especifica"><?= $amenaza_elegida->accion ?></textarea>
																		<input type="hidden" name="id_referencia[]" value="<?= $amenaza_elegida->id ?>"/>
																	</div>
																</div>
															<?php } ?>
														<?php } ?>
														<?php foreach ($amenazas_nuevas as $amenaza_nueva) {
															$amenaza_hermana = RespuestasObjetivosFoda::findOne($amenaza_nueva->id_padre);
														?>
																<div id="fila_accion_<?= $amenaza_hermana->id.'_'.$amenaza_hermana->id_par ?>" class="row mt-4">
																	<div class="col-md-5">
																		<p class="fuente_accion_especifica contenido_nombre"><?= $amenaza_nueva->nombre ?></p>
																		<div class="row">
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">Canvas</label>
																				<label class="contenido_accion_especifica contenido_canvas"><?= $amenaza_nueva->obtenerCanvas() ?></label>
																			</div>
																			<div class="col-md-6">
																				<label class="titular_accion_especifica">BSC</label>
																				<label class="contenido_accion_especifica contenido_bsc"><?= $amenaza_nueva->obtenerBSC() ?></label>
																			</div>
																		</div>
																	</div>
																	<div class="col-md-7">
																		<textarea class="form-control" name="accion[]" placeholder="Acción especifica"><?= $amenaza_nueva->accion ?></textarea>
																		<input type="hidden" name="id_referencia[]" value="<?= $amenaza_hermana->id.'_'.$amenaza_hermana->id_par ?>"/>
																	</div>
																</div>
														<?php } ?>
													</div>

													<div class="row mt-5">
														<div class="col-md-12 text-right">
															<input type="hidden" name="id_area_foda" value="4">
															<input type="hidden" name="regresar" value="9">
															<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
														</div>
													</div>
												<?php ActiveForm::end(); ?>
											</div>
										</div>

										<div id="tabe-5" class="container tab-pane <?= $regresar == 9 ? 'active' : 'fade' ?>">
											<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-competencias'], 'enableClientScript' => false]); ?>
												<div class="row">
													<div class="col-md-12" id="contenedor_pregunta_15">
														<h6 class="mt-3">¿Debemos trabajar este año en fortalecer o dar solución a algún comentario del mercado y de nuestros clientes? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-15" aria-expanded="false" aria-controls="collapse-duda-15"><i class="zmdi zmdi-help"></i></button></h6>
														<div id="collapse-duda-15" class="collapse mb-3" data-parent="#contenedor_pregunta_15">
										                    ¿Alguna de las opciones seleccionadas puede convertirse en un objetivo de la empresa?. Seleccione y especifique el modelo CANVAS y el BSC.
										                </div>
													</div>
												</div>

												<div class="row">
													<div class="col-md-12">
														<table class="table table-hover">
															<thead>
																<tr>
																	<th scope="col" class="white_space_unset">Tipo</th>
																	<th scope="col" class="white_space_unset">Competencia</th>
																	<th scope="col" class="white_space_unset"></th>
																	<th scope="col" class="white_space_unset">Canvas</th>
																	<th scope="col" class="white_space_unset">BSC</th>
																</tr>
															</thead>
															<tbody>
																<?= $widgetCompetenciasArriba->renderItems(); ?>
															</tbody>
														</table>
													</div>
												</div>

												<div class="row mt-5">
													<div class="col-md-12" id="contenedor_pregunta_16">
														<h6 class="mt-3">¿De lo que hacemos mal hoy, cual (es) tenemos que trabajar para cumplir nuestra visión? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-16" aria-expanded="false" aria-controls="collapse-duda-16"><i class="zmdi zmdi-help"></i></button></h6>
														<div id="collapse-duda-16" class="collapse mb-3" data-parent="#contenedor_pregunta_16">
										                    ¿Alguna de las opciones seleccionadas puede convertirse en un objetivo de la empresa?. Seleccione y especifique el modelo CANVAS y el BSC.
										                </div>
													</div>
												</div>

												<div class="row">
													<div class="col-md-12">
														<table class="table table-hover">
															<thead>
																<tr>
																	<th scope="col" class="white_space_unset">Tipo</th>
																	<th scope="col" class="white_space_unset">Competencia</th>
																	<th scope="col" class="white_space_unset"></th>
																	<th scope="col" class="white_space_unset">Canvas</th>
																	<th scope="col" class="white_space_unset">BSC</th>
																</tr>
															</thead>
															<tbody>
																<?= $widgetCompetenciasAbajo->renderItems(); ?>
															</tbody>
														</table>
													</div>
												</div>

												<div class="row mt-5">
													<div class="col-md-12 text-right">
														<input type="hidden" name="regresar" value="10">
														<button type="submit" name="guardar" class="btn btn-success waves-effect waves-light m-1">Guardar</button>
													</div>
												</div>
											<?php ActiveForm::end(); ?>
										</div>

										<div id="tabe-6" class="container tab-pane <?= $regresar == 10 ? 'active' : 'fade' ?>">
											<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-canvas'], 'enableClientScript' => false]); ?>
												<div class="row">
													<div class="col-md-12" id="contenedor_pregunta_17">
														<h6 class="mt-3">¿ Alguno de los cambios en el modelo de negocio según nuestra visión de 5 años, se tiene que trabajar este año? <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-17" aria-expanded="false" aria-controls="collapse-duda-17"><i class="zmdi zmdi-help"></i></button></h6>
														<div id="collapse-duda-17" class="collapse mb-3" data-parent="#contenedor_pregunta_17">
										                    Seleccione y especifique el modelo CANVAS y el BSC.
										                </div>
													</div>
												</div>
												<div class="row">
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_1->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-handshake-o fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_1" class="mb-5">
																	<?php
                                  // echo "<pre>";
                                  // print_r($area_1->obtenerRespuestasNuevasSelec());
                                  // exit;
                                   foreach ($area_1->obtenerRespuestasNuevasSelec() as $respuesta) {
																			$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																		?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
                                                  <select class="form-control single-select o1" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                                                    <option value="0">Selecciona...</option>
                                                    <option value="1">Socios clave</option>
                                                  </select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
          																					<option value="0">Selecciona...</option>
          																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                                                      // echo "<pre>";
                                                      // print_r($respuesta_objetivo_canvas);
                                                      // exit;
          																						$selected = '';
          																						$id_seleccionado_perspectiva = '0';
          																						if($respuesta_objetivo_canvas)
          																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

          																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
          																							$selected = ' selected';
          																					?>
																                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
          																					<?php } ?>
          																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_2->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-briefcase fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_2" class="mb-5">
																	<?php foreach ($area_2->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o2" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_3->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-star fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_3" class="mb-5">
																	<?php foreach ($area_3->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o3" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_4->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-gift fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_4" class="mb-5">
																	<?php foreach ($area_4->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o4" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_5->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-heart fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_5" class="mb-5">
																	<?php foreach ($area_5->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o5" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_6->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-truck fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_6" class="mb-5">
																	<?php foreach ($area_6->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o6" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_7->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-users fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_7" class="mb-5">
																	<?php foreach ($area_7->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o7" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_8->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-file-text-o fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_8" class="mb-5">
																	<?php foreach ($area_8->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o8" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												    <div class="col-sm-6">
												  		<div class="card">
												  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
														   		<div class="card-title fuente_titulo_canvas">
														   			<?= $area_9->nombre ?>
														   			<div class="card-action">
																		<i class="fa fa-money fuente_icono_canvas"></i>
													               	</div>
													   			</div>
														 	</div>
															<div class="card-body pt-0 p-2">
																<div id="body_9" class="mb-5">
																	<?php foreach ($area_9->obtenerRespuestasNuevasSelec() as $respuesta) {
																		$respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
																	?>
																		<div class="icheck-material-primary">
																			<input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
																			<label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
																		</div>
																		<div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">Canvas</label>
														                    	<select class="form-control single-select o9" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_canvas as $opcion_canvas) {
																						$selected = '';
																						$id_seleccionado_canvas = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_canvas = $respuesta_objetivo_canvas->id_area_canvas;

																						if($opcion_canvas->id == $id_seleccionado_canvas)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>

														                    <div class="form-group col-sm-6 text-center">
														                    	<label class="col-form-label form-control-label">BSC</label>
														                    	<select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
																					<option value="0">Selecciona...</option>
																					<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																						$selected = '';
																						$id_seleccionado_perspectiva = '0';
																						if($respuesta_objetivo_canvas)
																							$id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

																						if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
																							$selected = ' selected';
																					?>
																						<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																					<?php } ?>
																				</select>
														                    </div>
														                </div>
																	<?php } ?>
																</div>
															</div>
														</div>
												    </div>
												</div>

												<div class="row mt-5">
													<div class="col-md-12 text-right">
														<input type="hidden" name="regresar" value="15">
														<button type="submit" name="guardar" class="btn btn-success waves-effect waves-light m-1">Guardar</button>
													</div>
												</div>
											<?php ActiveForm::end(); ?>
										</div>
									</div>
								</div>
							</div><!--End Row-->
						</div>
						<div id="seccion-2" class="container tab-pane <?= $regresar >= 11 && $regresar <= 18 ? 'active' : 'fade' ?>">
							<div class="row">
								<div class="col-md-12">
									<div style="display:inline-block;width:100%;">
										<ul class="timeline timeline-horizontal">
											<li class="timeline-item">
												<a href="<?= Url::to(['objetivos/desarrollo', 'regresar' => 15]) ?>"><div id="badge_formular" class="timeline-badge<?= $regresar >= 16 && $regresar <= 18 ? '' : ' seleccionada' ?>">FORMULAR</div></a>
											</li>
											<li class="timeline-item">
												<a href="<?= Url::to(['objetivos/desarrollo', 'regresar' => 17]) ?>"><div id="badge_seleccionar" class="timeline-badge<?= $regresar >= 16 && $regresar <= 17 ? ' seleccionada' : '' ?>">SELECCIONAR</div></a>
											</li>
											<li class="timeline-item">
												<a href="<?= Url::to(['objetivos/desarrollo', 'regresar' => 18]) ?>"><div id="badge_agrupar" class="timeline-badge<?= $regresar == 18 ? ' seleccionada' : '' ?>">AGRUPAR</div></a>
											</li>
										</ul>
									</div>
								</div>
							</div>

							<div id="seccionFormular" class="<?= $regresar >= 16 && $regresar <= 18 ? ' d-none' : '' ?>">
                <!-- ********* FORMULARIOS PARA USUARIOS = l  -->
								<?php $form = ActiveForm::begin(['action' => ['objetivos/modificar-objetivos'], 'enableClientScript' => false]); ?>
									<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_existentes_formular">
						                    <button type="button" class="btn btn-link text-white shadow-none<?= $regresar == 15 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_existentes_formular" aria-expanded="<?= $regresar == 15 ? 'true' : 'false' ?>" aria-controls="seccion_existentes_formular">
					                      		Formular objetivos estratégicos con contenido trabajado
						                    </button>
						                </div>
						                <div id="seccion_existentes_formular" class="collapse<?= $regresar == 15 ? ' show' : '' ?>" data-parent="#seccionFormular">
						                  	<div class="card-body bg-white">
					                  			<table class="table table-hover">
													<thead>
														<tr>
															<th scope="col" class="white_space_unset column_5">No.</th>
															<th scope="col" class="white_space_unset column_20">Hecho</th>
															<th scope="col" class="white_space_unset column_35">Objetivo</th>
															<th scope="col" class="white_space_unset column_20">Canvas</th>
															<th scope="col" class="white_space_unset column_20">BSC</th>
														</tr>
													</thead>
													<tbody>
														<?php
															foreach ($objetivos_trabajados_foda as $key_objetivo_trabajado_foda => $objetivo_trabajado_foda) {
                                // echo "<pre>";
                                // print_r($objetivos_trabajados_foda);
                                // exit;
																$contador_objetivos_trabajados++;
														?>
																<tr id="fila_objetivo_trabajado_foda_<?= $objetivo_trabajado_foda->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_foda->nombre ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]"><?= $objetivo_trabajado_foda->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_foda->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_foda[<?= $objetivo_trabajado_foda->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_foda->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>

						                  				<?php
						                  					foreach ($objetivos_trabajados_competencias as $key_objetivo_trabajado_competencia => $objetivo_trabajado_competencia) {
					                  							$contador_objetivos_trabajados++;
				                  						?>
																<tr id="fila_objetivo_trabajado_competencia_<?= $objetivo_trabajado_competencia->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_competencia->obtenerNombre() ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]"><?= $objetivo_trabajado_competencia->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_competencia->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_competencia[<?= $objetivo_trabajado_competencia->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_competencia->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>

						                  				<?php
						                  					foreach ($objetivos_trabajados_canvas as $key_objetivo_trabajado_canvas => $objetivo_trabajado_canvas) {
					                  							$contador_objetivos_trabajados++;
				                  						?>
																<tr id="fila_objetivo_trabajado_canvas_<?= $objetivo_trabajado_canvas->id ?>">
								                  					<td class="white_space_unset column_5 fuente_peque"><?= $contador_objetivos_trabajados ?></td>
								                  					<td class="white_space_unset column_20 fuente_peque"><?= $objetivo_trabajado_canvas->obtenerNombre() ?></td>
								                  					<td class="white_space_unset column_35">
								                  						<textarea class="form-control contorno_resaltante" name="objetivo_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]"><?= $objetivo_trabajado_canvas->obtenerObjetivo() ?></textarea>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_area_canvas_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]">
      																		<option value="0">Selecciona...</option>
      																		<?php foreach ($opciones_canvas as $opcion_canvas) {
      																			$selected = '';
      																			if($opcion_canvas->id == $objetivo_trabajado_canvas->obtenerIdAareaCanvas()){
      																				$selected = ' selected';
      																			} ?>
      																			<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
      																		<?php } ?>
      																	</select>
								                  					</td>
								                  					<td class="white_space_unset column_20">
								                  						<select class="form-control single-select" name="id_perspectiva_trabajado_canvas[<?= $objetivo_trabajado_canvas->id ?>]">
																			<option value="0">Selecciona...</option>
																			<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
																				$selected = '';
																				if($opcion_perspectiva->id == $objetivo_trabajado_canvas->obtenerIdPerspectiva()){
																					$selected = ' selected';
																				} ?>
																				<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
																			<?php } ?>
																		</select>
								                  					</td>
																</tr>
						                  				<?php } ?>

													</tbody>
												</table>
						                  	</div>
						                </div>
					              	</div>

									<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_nuevas_formular">
					                    	<button type="button" class="btn btn-link text-white shadow-none<?= $regresar >= 11 && $regresar <= 14 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_nuevas_formular" aria-expanded="<?= $regresar >= 11 && $regresar <= 14 ? 'true' : 'false' ?>" aria-controls="seccion_nuevas_formular">
					                      		Formular nuevos objetivos
					                    	</button>
						                </div>

						                <div id="seccion_nuevas_formular" class="collapse<?= $regresar >= 11 && $regresar <= 14 ? ' show' : '' ?>" data-parent="#seccionFormular">
						                  	<div class="card-body bg-white">
												<div class="row">
												    <div class="col-lg-12">
												       <div class="card">
												            <div class="card-body">
												                <ul class="nav nav-pills nav-pills-dark nav-justified" role="tablist">
												                	<?php foreach ($opciones_perspectivas_ordenadas as $key_opcion => $opcion_perspectiva_ordenada) {
																		$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
																	?>
													                  	<li class="nav-item">
													                    	<a class="nav-link<?= $regresar == $key_opcion + 11 ? ' active' : '' ?>" data-toggle="pill" href="#area_formular_nuevo_<?= $opcion_perspectiva->id ?>" onclick="guardarRegresar(<?= $key_opcion + 11 ?>);"><span class="hidden-xs"><?= $opcion_perspectiva->nombre ?></span></a>
													                  	</li>
												                  	<?php } ?>
												                </ul>

												                <!-- Tab panes -->
												                <div class="tab-content">
												                	<?php foreach ($opciones_perspectivas_ordenadas as $key_opcion => $opcion_perspectiva_ordenada) {
																		$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
																	?>
													                  	<div id="area_formular_nuevo_<?= $opcion_perspectiva->id ?>" class="container tab-pane<?= $regresar == $key_opcion + 11 ? ' active' : '' ?>">
											                  				<div class="row mt-5">
																				<div class="col-md-12 text-right">
																					<button type="button" class="btn btn-primary waves-effect waves-light m-1" onclick="agregarNuevoObjetivo(<?= $opcion_perspectiva->id ?>);">Nuevo objetivo</button>
																				</div>
																			</div>

												                  			<table class="table table-hover">
																				<thead>
																					<tr>
																						<th scope="col" class="white_space_unset column_40">Objetivo</th>
																						<th scope="col" class="white_space_unset column_30">Canvas</th>
																						<th scope="col" class="white_space_unset column_20">BSC</th>
																						<th scope="col" class="white_space_unset column_10"></th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php foreach ($opcion_perspectiva->obtenerNuevosObjetivos() as $key_nuevo_objetivo => $nuevo_objetivo) { ?>
																						<tr id="fila_nuevo_objetivo_<?= $nuevo_objetivo->id ?>">
														                  					<td class="white_space_unset column_40">
														                  						<textarea class="form-control" name="objetivo_nuevo[]"><?= $nuevo_objetivo->objetivo ?></textarea>
														                  					</td>
														                  					<td class="white_space_unset column_30">
														                  						<select class="form-control single-select" name="id_area_canvas_nuevo[]">
																									<option value="0">Selecciona...</option>
																									<?php foreach ($opciones_canvas as $opcion_canvas) {
																										$selected = '';
																										if($opcion_canvas->id == $nuevo_objetivo->id_area_canvas){
																											$selected = ' selected';
																										} ?>
																										<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
																									<?php } ?>
																								</select>
														                  					</td>
														                  					<td class="white_space_unset column_20"><?= $nuevo_objetivo->obtenerBSC() ?></td>
																							<td class="white_space_unset column_10">
																								<input type="hidden" name="ids_nuevo[]" value="<?= $nuevo_objetivo->id ?>">
																								<button type="button" class="btn btn-danger waves-effect waves-light" onclick="eliminarNuevoObjetivo(<?= $nuevo_objetivo->id ?>);">
																									<i class="fa fa-trash"></i>
																								</button>
																							</td>
																						</tr>
													                  				<?php } ?>
																				</tbody>
																			</table>
													                  	</div>
										                  			<?php } ?>
											                	</div>
												            </div>
												        </div>
												    </div>
												</div>
					                  		</div>
						                </div>
					              	</div>

					              	<div class="row mt-3">
										<div class="col-md-12 text-right">
											<input type="hidden" id="campo_regresar_seccion_2" name="regresar" value="<?= $regresar ?>">
											<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
			              	</div>

			              	<div id="seccionSeleccionar" class="<?= $regresar >= 16 && $regresar <= 17 ? '' : 'd-none' ?>">
			              		<?php $form = ActiveForm::begin(['action' => ['objetivos/seleccionar-objetivos'], 'enableClientScript' => false]); ?>
				              		<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_existentes_seleccionar">
						                    <button type="button" class="btn btn-link text-white shadow-none<?= $regresar == 17 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_existentes_seleccionar" aria-expanded="<?= $regresar == 17 ? 'true' : 'false' ?>" aria-controls="seccion_existentes_seleccionar">
					                      		Seleccionar objetivos estratégicos con contenido trabajado
						                    </button>
						                </div>
						                <div id="seccion_existentes_seleccionar" class="collapse<?= $regresar == 17 ? ' show' : '' ?>" data-parent="#seccionSeleccionar">
						                  	<div class="card-body bg-white">
												<div class="row">
													<?php foreach ($objetivos_trabajados_listos as $objetivo_trabajado) { ?>
														<div class="col-md-6">
															<div class="icheck-material-primary">
																<input type="checkbox" id="objetivo_trabajado<?= $objetivo_trabajado->id ?>" class="objetivo_elegible_existente" name="objetivos_seleccionar[]" value="<?= $objetivo_trabajado->id ?>" <?= $objetivo_trabajado->seleccionado == '1' ? ' checked' : '' ?>/>
																<label for="objetivo_trabajado<?= $objetivo_trabajado->id ?>"><?= $objetivo_trabajado->objetivo == '' ? '-' : $objetivo_trabajado->objetivo ?></label>
															</div>
														</div>
													<?php } ?>
												</div>
						                  	</div>
						                </div>
					              	</div>

				              		<div class="card mb-2">
						                <div class="card-header bg-warning" data-toggle="collapse" data-target="#seccion_nuevas_seleccionar">
					                    	<button type="button" class="btn btn-link text-white shadow-none<?= $regresar == 16 ? '' : ' collapsed' ?>" data-toggle="collapse" data-target="#seccion_nuevas_seleccionar" aria-expanded="<?= $regresar == 16 ? 'true' : 'false' ?>" aria-controls="seccion_nuevas_seleccionar">
					                      		Seleccionar nuevos objetivos
					                    	</button>
						                </div>

						                <div id="seccion_nuevas_seleccionar" class="collapse<?= $regresar == 16 ? ' show' : '' ?>" data-parent="#seccionSeleccionar">
						                  	<div class="card-body bg-white">

												<div class="row">
													<?php foreach ($objetivos_nuevos_listos as $objetivo_nuevo) { ?>
														<div class="col-md-6">
															<div class="icheck-material-primary">
																<input type="checkbox" id="objetivo_nuevo_<?= $objetivo_nuevo->id ?>" class="objetivo_elegible_nuevo" name="objetivos_seleccionar[]" value="<?= $objetivo_nuevo->id ?>" <?= $objetivo_nuevo->seleccionado == '1' ? ' checked' : '' ?>/>
																<label for="objetivo_nuevo_<?= $objetivo_nuevo->id ?>"><?= $objetivo_nuevo->objetivo == '' ? '-' : $objetivo_nuevo->objetivo ?></label>
															</div>
														</div>
													<?php } ?>
												</div>

					                  		</div>
						                </div>
					              	</div>

					              	<div class="row mt-2">
										<div class="col-md-12 text-right">
											<input type="hidden" name="regresar" value="17">
											<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
			              	</div>

			              	<div id="seccionAgrupar" class="<?= $regresar == 18 ? '' : 'd-none' ?>">
			              		<?php $form = ActiveForm::begin(['action' => ['objetivos/agrupar-formulados'], 'enableClientScript' => false]); ?>
									<div class="row" id="contenedor_unir_objetivos">
										<?php
											$clase_contador_objetivos = 0;
											foreach ($objetivos_elegidos as $objetivo_elegido) {
												$clase_usar_objetivo = '';
												if($objetivo_elegido->id_par != '0'){
													if(isset($usados_objetivos[$objetivo_elegido->id])){
														$clase_usar_objetivo = ' '.$usados_objetivos[$objetivo_elegido->id];
													}else{
														$usados_objetivos[$objetivo_elegido->id_par] = $colores_objetivos[$clase_contador_objetivos];
														$clase_usar_objetivo = ' '.$colores_objetivos[$clase_contador_objetivos];
														$clase_contador_objetivos++;
													}
												}
										?>
											<div class="col-md-6">
												<div class="icheck-material-primary<?= $clase_usar_objetivo ?>">
													<input type="checkbox" id="objetivo_elegido_<?= $objetivo_elegido->id ?>" class="objetivo_elegido" name="elementos[]" value="<?= $objetivo_elegido->id ?>"<?= $objetivo_elegido->id_par != '0' ? ' checked' : '' ?>/>
													<label for="objetivo_elegido_<?= $objetivo_elegido->id ?>"><?= $objetivo_elegido->objetivo ?></label>
												</div>
											</div>
										<?php } ?>
									</div>

									<div class="row">
										<div class="col-md-12">
											<h6 class="mt-3">Nuevos objetivos.
										</div>
									</div>

									<div id="contenedor_nuevos_objetivos">
										<?php foreach ($objetivos_nuevos_agrupados as $objetivo_nuevo_agrupado) {
											$objetivo_hermano = RespuestasObjetivos::findOne($objetivo_nuevo_agrupado->id_padre);
											$clase_usar_objetivo = '';

											if(isset($usados_objetivos[$objetivo_hermano->id])){
												$clase_usar_objetivo = ' '.$usados_objetivos[$objetivo_hermano->id];
											}

											if(isset($usados_objetivos[$objetivo_hermano->id_par])){
												$clase_usar_objetivo = ' '.$usados_objetivos[$objetivo_hermano->id_par];
											}


											?>
											<div class="row nuevo_objetivo" id="fila_fusion_<?= $objetivo_hermano->id.'_'.$objetivo_hermano->id_par ?>">
												<div class="form-group col-md-2">
													<label class="col-form-label form-control-label">Color</label>
													<div class="icheck-material-primary<?= $clase_usar_objetivo ?>">
														<input type="checkbox" id="duia_<?= $objetivo_nuevo_agrupado->id_padre ?>" class="dui_check" value="0" checked/>
														<input type="hidden" name="involucrados[]" value="<?= $objetivo_hermano->id.'_'.$objetivo_hermano->id_par ?>" checked/>
														<label for="duia_<?= $objetivo_nuevo_agrupado->id_padre ?>"></label>
													</div>
												</div>

												<div class="form-group col-md-4">
													<label class="col-form-label form-control-label">Objetivo</label>
													<input class="form-control" type="text" name="objetivo[]" value="<?= $objetivo_nuevo_agrupado->objetivo ?>">
												</div>

												<div class="form-group col-md-3">
													<label class="col-form-label form-control-label">Canvas</label>
													<select class="form-control single-select" name="id_area_canvas[]">
														<option value="0">Selecciona...</option>
														<?php foreach ($opciones_canvas as $opcion_canvas) {
															$selected = '';
															if($opcion_canvas->id == $objetivo_nuevo_agrupado->id_area_canvas){
																$selected = ' selected';
															} ?>
															<option value="<?= $opcion_canvas->id ?>"<?= $selected ?>><?= $opcion_canvas->nombre ?></option>
														<?php } ?>
													</select>
												</div>

												<div class="form-group col-md-3">
													<label class="col-form-label form-control-label">BSC</label>
													<select class="form-control single-select" name="id_perspectiva[]">
														<option value="0">Selecciona...</option>
														<?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
															$selected = '';
															if($opcion_perspectiva->id == $objetivo_nuevo_agrupado->id_perspectiva){
																$selected = ' selected';
															} ?>
															<option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										<?php } ?>
									</div>

									<div class="row mt-5">
										<div class="col-md-12 text-right">
											<input type="hidden" name="regresar" value="18">
											<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
			              	</div>
						</div>
						<div id="seccion-3" class="container tab-pane <?= $regresar >= 19 && $regresar <= 19 ? 'active' : 'fade' ?>">
							<?php $form = ActiveForm::begin(['action' => ['objetivos/definir-objetivos'], 'enableClientScript' => false]); ?>

								<?php foreach ($objetivos_totales as $key_objetivo => $objetivo) { ?>
									<div class="row">
										<div class="form-group col-lg-6">
											<label class="col-form-label form-control-label">Objetivo <?= $key_objetivo + 1 ?></label>
											<input type="text" value="<?= $objetivo->objetivo ?>" class="form-control" disabled />
										</div>

										<div class="form-group col-lg-6">
											<label class="col-form-label form-control-label">Definición <?= $key_objetivo + 1 ?></label>
											<textarea class="form-control" name="definicion[<?= $objetivo->id ?>]"><?= $objetivo->definicion ?></textarea>
										</div>
									</div>
								<?php } ?>

								<div class="row mt-5">
									<div class="col-md-12 text-right">
										<input type="hidden" name="regresar" value="19">
										<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
									</div>
								</div>

							<?php ActiveForm::end(); ?>
						</div>
						<div id="seccion-4" class="container tab-pane <?= $regresar >= 20 && $regresar <= 20 ? 'active' : 'fade' ?>">
					        <!-- <div class="row text-right mb-3">
					        	<div class="col-md-12">
					          		<div class="icheck-material-warning icheck-inline">
					                	<input type="radio" id="check_directa" name="tipo_accion" value="1" checked>
						                <label for="check_directa">Directa</label>
					              	</div>
					              	<div class="icheck-material-warning icheck-inline">
						                <input type="radio" id="check_indirecta" name="tipo_accion" value="2">
						                <label for="check_indirecta">Indirecta</label>
					              	</div>
					              	<div class="icheck-material-danger icheck-inline">
						                <input type="radio" id="check_borrar" name="tipo_accion" value="3">
						                <label for="check_borrar">Borrar</label>
					              	</div>
				              	</div>
					      	</div> -->

							<?php $form = ActiveForm::begin(['action' => ['objetivos/mapa'], 'enableClientScript' => false]); ?>
								<?php foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
									$opcion_perspectiva = PerspectivasAnalisis::findOne($opcion_perspectiva_ordenada->id_perspectiva);
								?>
								 	<div class="row fila_bsc">
								 		<div class="col-md-3 row-title">
								 			<?= $opcion_perspectiva->nombre ?>
								 		</div>

								 		<div id="contenedor_bsc-<?= $opcion_perspectiva->id ?>" class="col-md-9 contenedor_bsc row">
								 			<?php foreach ($opcion_perspectiva->obtenerObjetivosOrdenados() as $objetivo) { ?>
								 				<div id="drag-<?= $objetivo->id ?>" class="cartridge col-md-3 objetivo_perspectiva_<?= $opcion_perspectiva->id ?>">
								 					<p><?= $objetivo->objetivo ?></p>
								 					<input type="hidden" name="objetivos[<?= $opcion_perspectiva->id ?>][]" value="<?= $objetivo->id ?>">
								 				</div>
						 					<?php } ?>
								 		</div>
								 	</div>
								<?php } ?>

								<div id="contenedor_relaciones">
									<?php foreach ($relaciones_objetivos as $relacion_objetivos) { ?>
										<input type="hidden" class="ob_drag-<?= $relacion_objetivos->id_origen ?> ob_drag-<?= $relacion_objetivos->id_destino ?>" name="relaciones[<?= $relacion_objetivos->tipo_relacion ?>][]" value="<?= $relacion_objetivos->id_origen ?>-<?= $relacion_objetivos->id_destino ?>">
									<?php } ?>
								</div>

								<div class="row mt-5">
									<div class="col-md-12 text-right">
										<input type="hidden" name="regresar" value="20">
										<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
									</div>
								</div>
							<?php ActiveForm::end(); ?>
						</div>
						<div id="seccion-5" class="container tab-pane <?= $regresar >= 21 && $regresar <= 21 ? 'active' : 'fade' ?>">
							<div class="row">
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_1->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-handshake-o fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_1" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_1->pregunta_fija ?></p>
												<?php foreach ($area_1->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_2->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-briefcase fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_2" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_2->pregunta_fija ?></p>
												<?php foreach ($area_2->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>

									<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_3->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-star fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_3" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_3->pregunta_fija ?></p>
												<?php foreach ($area_3->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-4 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_4->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-gift fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_4" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_4->pregunta_fija ?></p>
												<?php foreach ($area_4->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_5->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-heart fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_5" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_5->pregunta_fija ?></p>
												<?php foreach ($area_5->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>

									<div class="card altura_media card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_6->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-truck fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_6" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_6->pregunta_fija ?></p>
												<?php foreach ($area_6->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
							  		<div class="card altura_total card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_7->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-users fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_7" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_7->pregunta_fija ?></p>
												<?php foreach ($area_7->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							</div>
							<div class="row mt-3">
							    <div class="col-sm-12 col-md-6">
							  		<div class="card card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_8->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-file-text-o fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_8" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_8->pregunta_fija ?></p>
												<?php foreach ($area_8->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
							    <div class="col-sm-12 col-md-6">
							  		<div class="card card_blanca">
							  			<div class="card-header border_card_canvas pl-2 pr-2 pb-0">
									   		<div class="card-title fuente_titulo_canvas">
									   			<?= $area_9->nombre ?>
									   			<div class="card-action">
													<i class="fa fa-money fuente_icono_canvas"></i>
								               	</div>
								   			</div>
									 	</div>
										<div class="card-body pt-0 p-2">
											<div id="body_9" class="mb-5">
												<p class="fuente_pregunta_canvas mb-1"><?= $area_9->pregunta_fija ?></p>
												<?php foreach ($area_9->obtenerObjetivos() as $respuesta) {
													echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->objetivo.'</p>';
												} ?>
											</div>
										</div>
									</div>
							    </div>
                  				<div class="col-md-12 text-right">
                    				<form action="sig-seccion" method="post">
										<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-objetivos" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
									</form>
                  				</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
<?php } ?>
