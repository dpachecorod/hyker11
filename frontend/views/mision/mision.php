<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/mision/mision.css');
$this->registerCssFile('@web/plantilla_2/plugins/notifications/css/lobibox.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css');


$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/lobibox.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/notifications.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery-ui-1.10.4.custom.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/mision/mision.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Misión';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'mision/instrucciones';

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
?>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['mision/mision']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Misión</span></a>
					</li>
					<li class="nav-item">
						<a id="btn_proposito" class="nav-link" href="<?= $mision ? ($mision->estaRespondido() ? Url::to(['mision/proposito']) : 'javascript:void(0)') : 'javascript:void(0)' ?>"><i class="icon-user"></i> <span class="hidden-xs">Propósito central</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="tabe-12" class="container tab-pane active">
						<div class="">

							<div class="col-lg-12">
								<h6 class="mt-3"><?= $parametros->instrucciones_mision ?><?= $parametros->tieneInstruccionesMision() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$parametros->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$parametros->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($parametros->tieneInstruccionesMision()){ ?>
									<div id="collapse-duda-<?= $parametros->id ?>" class="collapse mb-3" data-parent="#tabe-12">
					                    <?= $parametros->preguntas_mision ?>
					                </div>
				                <?php } ?>
				            </div>

							<div class="col-lg-12 mt-3">
								<?php $form = ActiveForm::begin(['action' => ['mision/guardar-mision'], 'enableClientScript' => false]); ?>
									<div class="row">
										<div class="col-lg-6 contenedor_cuadro_mision_superior">
											<div class="form-group cuadro_mision">
												<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_1 ?></label>
												<label class="form-control-label float_right mb-0">1</label>
												<textarea class="form-control campo_pregunta" name="pregunta_1" rows=2 <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $mision ? $mision->pregunta_1 : '' ?></textarea>
											</div>
										</div>

										<div class="col-lg-6 contenedor_cuadro_mision_superior">
											<div class="form-group cuadro_mision">
												<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_2 ?></label>
												<label class="form-control-label float_right mb-0">2</label>
												<textarea class="form-control campo_pregunta" name="pregunta_2" rows=2 <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $mision ? $mision->pregunta_2 : '' ?></textarea>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-lg-6 contenedor_cuadro_mision">
											<div class="form-group cuadro_mision">
												<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_3 ?></label>
												<label class="form-control-label float_right mb-0">3</label>
												<textarea class="form-control campo_pregunta" name="pregunta_3" rows=2 <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $mision ? $mision->pregunta_3 : '' ?></textarea>
											</div>
										</div>

										<div class="col-lg-6 contenedor_cuadro_mision">
											<div class="form-group cuadro_mision">
												<label class="form-control-label float_left mb-0"><?= $parametros->pregunta_4 ?></label>
												<label class="form-control-label float_right mb-0">4</label>
												<textarea class="form-control campo_pregunta" name="pregunta_4" rows=2 <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $mision ? $mision->pregunta_4 : '' ?></textarea>
											</div>
										</div>

									</div>

									<div class="row mt-1">
										<div class="col-lg-12">
											<div class="form-group">
												<label class="form-control-label">Misión:</label>
												<textarea id="campo_mision" class="form-control" name="mision" rows="4" style="border: 2px solid black; background-image: url(/images/fondo_textarea_2.png); background-repeat: no-repeat; background-position: center; background-size: cover;" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $mision ? $mision->mision : '' ?></textarea>
											</div>
										</div>
									</div>

									<div class="form-group row">
										<div class="col-lg-12 text-right">
											<?php
											if($tipo_usuario == 1){ ?>
												<button type="submit" id="btn_guardar_continuar" class="btn btn-success" name="guardar" <?= $mision ? ($mision->estaRespondido() ? '' : 'disabled') : 'disabled' ?>>Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php }
											if($tipo_usuario == 2){ ?>
												<button type="submit" id="btn_guardar_continuar" class="btn btn-success" name="guardar" <?= $mision ? ($mision->estaRespondido() ? '' : 'disabled') : 'disabled' ?>>Continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php } ?>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
