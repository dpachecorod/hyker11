<?php

use yii\helpers\Url;
use yii\db\Query;

use yii\bootstrap\ActiveForm;

use common\models\AreasMotor;
use common\models\IndicadoresMotor;
use common\models\RespuestasIndicadoresAreas;

//$this->registerCssFile('@web/plantilla_2/plugins/notifications/css/lobibox.min.css');

//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/lobibox.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/notifications.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/motor/indicadores.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/motor/indicadores.css', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Motor económico';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/instrucciones';
?>

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body ind_cb">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['motor/seleccion']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Selección de áreas</span></a>
					</li>

					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['motor/indicadores']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Indicadores por área</span></a>
					</li>

					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['motor/motor']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Motor económico</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<?php
					if ($tipo_usuario == 1) { ?>
						<div id="tabe-13" class="container tab-pane active">
							<?php if(count($respuestas_areas_motor) == 0){ ?>
								<h6 class="mt-3 text-center">Debes de seleccionar por lo menos un área en la sección de "Selección de áreas".</h6>
								<button type="button" id="btn_num_1" class="btn btn-primary d-none">Elegir #1</button>
							<?php }else{
								// print_r(count($respuesta_areas_motor));
				        		// exit();
							 	$form = ActiveForm::begin(['id' => 'indicadoresForm', 'action' => ['motor/guardar-indicadores'], 'enableClientScript' => false]); ?>
									<h6 class="mt-3"><?= $pregunta_duda_2->pregunta ?><?= $pregunta_duda_2->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$pregunta_duda_2->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$pregunta_duda_2->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
									<?php if($pregunta_duda_2->tieneInstrucciones()){ ?>
										<div id="collapse-duda-<?= $pregunta_duda_2->id ?>" class="collapse mb-3" data-parent="#tabe-13">
						                    <?= $pregunta_duda_2->instrucciones ?>
						                </div>
					                <?php } ?>
				              		<div class="row">
					              		<?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
						              			if($respuesta_area->id_area == '-1'){
						              				$indicadores = IndicadoresMotor::find()->where('id_area = -1 AND eliminado = 0')->all();
						              				$indicadores_externos = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$respuesta_area->id.' AND id_indicador = 0 AND eliminado = 0')->all();
						              			}else{
						              				$area_motor = AreasMotor::findOne($respuesta_area->id_area);
						              				$indicadores = IndicadoresMotor::find()->where('id_area = '.$area_motor->id.' AND eliminado = 0')->all();
						              				$indicadores_externos = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$respuesta_area->id.' AND id_indicador = 0 AND eliminado = 0')->all();
						              			}
				              				?>
											<div class="col-md-12">
												<?php if($respuesta_area->id_area == '-1'){ ?>
				              						<h6 class="mt-5"><button type="button" class="btn btn-sm btn-circle btn-success btn_nuevo_indicador" data-id_area="<?= $respuesta_area->id ?>" data-nombre="<?= strtolower($respuesta_area->descripcion) ?>"><i class="zmdi zmdi-plus"></i></button> <?= $respuesta_area->descripcion ?></h6>
	      										<?php }else{ ?>
				              						<h6 class="mt-5"><button type="button" class="btn btn-sm btn-circle btn-success btn_nuevo_indicador" data-id_area="<?= $respuesta_area->id ?>" data-nombre="<?= strtolower($area_motor->nombre) ?>"><i class="zmdi zmdi-plus"></i></button> <?= $area_motor->nombre ?></h6>
	          									<?php } ?>
							              		<div class="row mt-3" id="contenedor_indicadores_<?= $respuesta_area->id ?>">
							              			<?php
							              				$key_indicador = 0;
							              				$key_indicador_externo = 0;
							              			?>
				              						<?php foreach ($indicadores as $key_indicador => $indicador) { ?>
								              			<div class="col-sm-12 col-md-4">
							              					<div class="icheck-material-primary<?= ($indicador->verOrden($respuesta_area->id) == '1' || $indicador->verOrden($respuesta_area->id) == '2') ? ' check_primero_1' : '' ?>">
																				<input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="<?= $indicador->id ?>"<?= $indicador->estaChecada($respuesta_area->id) ? ' checked' : '' ?> />
																				<label for="indicador_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + 1 ?>"><?= $indicador->nombre ?></label>
																			</div>

																			<input type="checkbox" class="oculto_<?= $respuesta_area->id ?> d-none" id="oculto_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + 1 ?>" name="oculto[<?= $respuesta_area->id ?>][]" value="<?= $indicador->estaChecada($respuesta_area->id) ? $indicador->verOrden($respuesta_area->id) : '0' ?>"<?= $indicador->estaChecada($respuesta_area->id) ? ' checked' : '' ?>/>
																		</div>
							              			<?php } ?>
							              			<?php
							              				if(count($indicadores) > 0){
							              					$key_indicador++;
							              				}
							              			?>

			              							<?php foreach ($indicadores_externos as $key_indicador_externo => $indicador_externo) { ?>
								              			<div class="col-sm-12 col-md-4">
							              					<div class="icheck-material-primary<?= ($indicador_externo->orden == '1' || $indicador_externo->orden == '2') ? ' check_primero_1' : '' ?>">
																				<input type="checkbox" class="indicador_<?= $respuesta_area->id ?> check_indicador" id="indicador_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + (int)$key_indicador_externo + 1 ?>" name="indicador[<?= $respuesta_area->id ?>][]" value="0_+<?= $indicador_externo->id ?>_<?= $indicador_externo->indicador ?>" checked/>
																				<label for="indicador_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + (int)$key_indicador_externo + 1 ?>"><?= $indicador_externo->indicador ?></label>
																			</div>

																			<input type="checkbox" class="oculto_<?= $respuesta_area->id ?> d-none" id="oculto_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + (int)$key_indicador_externo + 1 ?>" name="oculto[<?= $respuesta_area->id ?>][]" value="<?= $indicador_externo->orden ?>" checked />
																		</div>
							              			<?php } ?>
							              		</div>
						              		</div>
				              			<?php } ?>
				              		</div>

			              			<div class="form-group row mt-3">
										<div class="col-lg-12 text-right">
											<a href="<?= Url::to(['motor/seleccion']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
											<input id="cont_areas" type="hidden" name="" value="<?= $cont ?>">
											<button type="button" class="btn btn-success" onclick="myFunction();" name="guardar"<?= count($respuestas_areas_motor) > 0 ? '' : ' disabled' ?>>Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
							<?php } ?>
						</div>
					<?php } else { ?>
						<div id="tabe-43" class="container tab-pane active">
							<?php if(count($respuestas_areas_motor) == 0){ ?>
								<h6 class="mt-3 text-center">Debes de seleccionar por lo menos un área en la sección de "Selección de áreas".</h6>
								<button type="button" id="btn_num_1" class="btn btn-primary d-none">Elegir #1</button>
							<?php }else{
				 				$form = ActiveForm::begin(['action' => ['motor/guardar-indicadores'], 'enableClientScript' => false]); ?>
									<div class="row">
										<?php foreach ($respuestas_areas_motor as $key_area => $respuesta_area) {
											$area_motor = AreasMotor::findOne($respuesta_area->id_area);
										?>
											<div class="col-md-12">
												<?php if($respuesta_area->id_area == '-1'){ ?>
													<h5 class="mt-5 ind_title"></i> <?= $respuesta_area->descripcion ?></h6>
													<hr class="title">
												<?php }else{ ?>
													<h5 class="mt-5 ind_title"></i> <?= $area_motor->nombre ?></h6>
													<hr class="title">
												<?php } ?>
												<div class="row mt-3" id="contenedor_indicadores_<?= $respuesta_area->id ?>">
													<?php foreach ($indicadores as $key_indicador => $indic) {
														if ($indic['id_respuesta_area'] == $respuesta_area->id) { ?>
																<div class="col-sm-12 col-md-4">
																	<label class="ind_text" for="indicador_<?= $respuesta_area->id ?>_<?= (int)$key_indicador + 1 ?>"><i class="fa fa-check-circle"></i> <?= $indic['indicador'] ?></label>
																</div>
														<?php 	}
													} ?>
												</div>
											</div>
										<?php } ?>
									</div>
									<div class="form-group row mt-3">
										<div class="col-lg-12 text-right">
											<a href="<?= Url::to(['motor/seleccion']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
											<?php
											if ($tipoUsuario == 1) { ?>
												<button type="submit" class="btn btn-success" name="guardar"<?= count($respuestas_areas_motor) > 0 ? '' : ' disabled' ?>>Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php } else { ?>
												<button type="submit" class="btn btn-success" name="guardar">Continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php } ?>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
							<?php } ?>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!--Nueva Modal -->
<div class="modal fade" id="modalNuevoIndicador">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 id="titulo_nuevo" class="modal-title text-white"></h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card p-3">
					<div class="row">
						<div class="form-group col-lg-12">
							<label class="col-form-label form-control-label">Nuevo indicador:</label>
							<input type="text" class="form-control" id="campo_indicador">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<button id="btn_guardar_indicador" type="button" class="btn btn-success btn_agregar_indicador"><i class="fa fa-check-square-o"></i> Guardar</button>
				<input type="hidden" id="id_area_indicador" value="">
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="indicadoresModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog" role="document">
    	<div class="modal-content">
      		<div class="modal-header">
        		<h4 class="modal-title" id="exampleModalLabel">¡Precaución!</h4>
    			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      				<span aria-hidden="true">&times;</span>
    			</button>
  			</div>
      		<div class="modal-body">
				<label id="lblSB" for=""></label> <br>
      		</div>
  			<div class="modal-footer">
        		<button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
        		<button type="button" class="btn btn-success" onclick="sendData()">Guardar y continuar</button>
      		</div>
		</div>
  	</div>
</div>
