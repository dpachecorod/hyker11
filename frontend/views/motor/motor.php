<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\AreasMotor;
use common\models\RespuestasIndicadoresAreas;

$this->registerCssFile('@web/css/motor/motor.css');

//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/lobibox.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/notifications.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/motor/motor.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Motor económico';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'motor/instrucciones';

?>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['motor/seleccion']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Selección de áreas</span></a>
					</li>

					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['motor/indicadores']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Indicadores por área</span></a>
					</li>

					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['motor/motor']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Motor económico</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="tabe-14" class="container tab-pane active">
						<?php if(count($respuestas_areas_motor) == 0){ ?>
							<h6 class="mt-3 text-center">Debes de seleccionar por lo menos un área en la sección de "Selección de áreas".</h6>
						<?php }else{ ?>
							<?php $form = ActiveForm::begin(['action' => ['motor/guardar-motor'], 'enableClientScript' => false]); ?>
			              		<div class="row">
			              			<div id="pregunta_duda_<?= $pregunta_duda_3->id ?>" class="form-group col-sm-12">
														<h6 class="mt-3"><?= $pregunta_duda_3->pregunta ?><?= $pregunta_duda_3->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$pregunta_duda_3->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$pregunta_duda_3->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
														<?php if($pregunta_duda_3->tieneInstrucciones()){ ?>
															<div id="collapse-duda-<?= $pregunta_duda_3->id ?>" class="collapse mb-3" data-parent="#pregunta_duda_<?= $pregunta_duda_3->id ?>">
											                    <?= $pregunta_duda_3->instrucciones ?>
												            </div>
						                				<?php } ?>
														<select class="form-control" name="indicador_1"<?= $tipo_usuario == 1 ? '' : 'disabled' ?>>
															<?php
															$nombres_area = array();
															foreach ($respuestas_areas_motor as $respuesta_areas_motor) {
																if($respuesta_areas_motor->id_area == '-1'){
																	$nombres_area[$respuesta_areas_motor->id] = $respuesta_areas_motor->descripcion;
																}else{
																	$area_motor = AreasMotor::findOne($respuesta_areas_motor->id_area);
																	$nombres_area[$respuesta_areas_motor->id] = $area_motor->nombre;
																}
															}

															asort($nombres_area);

															foreach ($nombres_area as $id_respuesta_area_motor => $value) {
																$respuestas_indicador_area = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$id_respuesta_area_motor.' AND orden != 0 AND eliminado = 0')->orderBy(['id_respuesta_area' => SORT_ASC])->all(); ?>
																<optgroup label="<?= $value ?>">
																	<?php foreach ($respuestas_indicador_area as $respuesta_indicador_area) { ?>
																		<option value="<?= $respuesta_indicador_area->id ?>"<?= $respuesta_indicador_area->orden == '2' ? ' selected' : '' ?>><?= $respuesta_indicador_area->indicador ?></option>
																	<?php } ?>
																</optgroup>
															<?php } ?>
														</select>
													</div>

													<div id="pregunta_duda_<?= $pregunta_duda_4->id ?>" class="form-group col-sm-12">
														<h6 class="mt-3"><?= $pregunta_duda_4->pregunta ?><?= $pregunta_duda_4->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$pregunta_duda_4->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$pregunta_duda_4->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
														<?php if($pregunta_duda_4->tieneInstrucciones()){ ?>
															<div id="collapse-duda-<?= $pregunta_duda_4->id ?>" class="collapse mb-3" data-parent="#pregunta_duda_<?= $pregunta_duda_4->id ?>">
											                    <?= $pregunta_duda_4->instrucciones ?>
											                </div>
										                <?php } ?>
														<textarea class="form-control" name="motor_descripcion"<?= $tipo_usuario == 1 ? '' : 'disabled' ?>><?php if(isset($respuesta_motor->descripcion)){ echo $respuesta_motor->descripcion; }?></textarea>
													</div>
			              		</div>

						<?php } ?>


						<div class="col-lg-12 text-right">
							<div class="btn-group float-sm-left">
								<a href="<?= Url::to(['motor/indicadores']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								<button type="submit" class="btn btn-success" name="guardar"<?= count($respuestas_areas_motor) > 0 ? '' : ' disabled' ?> <?= $tipo_usuario == 1 ? '' : 'hidden'?>>Guardar</button>
								<?php ActiveForm::end(); ?>
							</div>

              <div class="btn-group float-sm-right mr-1">
								<form action="sig-seccion" method="post">
									<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-motor" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
