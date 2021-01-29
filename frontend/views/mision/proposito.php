<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/mision/proposito.css');
$this->registerCssFile('@web/plantilla_2/plugins/notifications/css/lobibox.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css');


$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/lobibox.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/notifications.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery.connectingLine.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/connect/jquery-ui-1.10.4.custom.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/mision/proposito.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Propósito central';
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
						<a class="nav-link" href="<?= Url::to(['mision/mision']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Misión</span></a>
					</li>
					<li class="nav-item">
						<a id="btn_proposito" class="nav-link active" href="<?= Url::to(['mision/proposito']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Propósito central</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="tabe-13" class="container tab-pane active">
						<div class="row">

							<div class="col-lg-12">
								<h6 class="mt-3"><?= $parametros->instrucciones_proposito ?><?= $parametros->tieneInstruccionesProposito() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$parametros->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$parametros->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($parametros->tieneInstruccionesProposito()){ ?>
									<div id="collapse-duda-<?= $parametros->id ?>" class="collapse mb-3" data-parent="#tabe-13">
					                    <?= $parametros->preguntas_proposito ?>
					                </div>
				                <?php } ?>
				            </div>
						</div>
						<div class="row">
							<div class="col-lg-12 mt-3">
								<?php $form = ActiveForm::begin(['action' => ['mision/guardar-proposito'], 'enableClientScript' => false]); ?>
									<div class="row">
										<div class="col-lg-6">
											<div class="row">
												<div class="col-lg-12">
													<div id="contenedor_1" class="d-none">
														<span id="titulo_inicio" class="display_block"><b>¿Que hace hoy tu empresa?</b></span>
														<textarea id="campo_1" class="campo_texto display_block" name="pregunta_1" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_1 : '' ?></textarea>
													</div>
												</div>
											</div>

											<div class="row" style="margin-top: 70px;">
												<div class="col-lg-12">
													<ul class="circle-container" style="background-image: url(<?= Url::to('@web/images/Imagen1.png') ?>); background-repeat: no-repeat; background-size: contain;">
														<li id="punto_1" data-orientation="1" data-side="Left" class="punto_btn"><img src="<?= Url::to('@web/images/numero_1.png') ?>"></li>
														<li id="punto_2" data-orientation="4" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_2.png') ?>"></li>
														<li id="punto_3" data-orientation="2" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_3.png') ?>"></li>
														<li id="punto_4" data-orientation="2" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_4.png') ?>"></li>
														<li id="punto_5" data-orientation="5" data-side="Right" class="punto_btn"><img src="<?= Url::to('@web/images/numero_5.png') ?>"></li>
														<li id="punto_6" data-orientation="3" data-side="Left" class="punto_btn"><img src="<?= Url::to('@web/images/numero_6.png') ?>"></li>
													</ul>
												</div>
											</div>

											<div class="row" style="margin-top: 70px;">
												<div class="col-lg-12">
													<div id="contenedor_6" class="d-none">
														<span id="titulo_final" class="display_block"><b>¿Por qué es importante?</b></span>
														<textarea id="campo_6" class="campo_texto display_block" name="pregunta_6" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_6 : 'Tu proposito central es: ' ?></textarea>
													</div>
												</div>
											</div>
										</div>
										<div class="col-lg-6">
											<div class="row">
												<div class="col-lg-12">
													<div id="contenedor_2" class="contenedor_campo d-none">
														<div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Por qué es importante?</div>
														<div class="rectangle"><textarea class="textarea_rectangle campo_texto" id="campo_2" name="pregunta_2" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_2 : '' ?></textarea></div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
													<div id="contenedor_3" class="contenedor_campo d-none">
														<div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Que impacto tiene?</div>
														<div class="rectangle"><textarea class="textarea_rectangle campo_texto" id="campo_3" name="pregunta_3" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_3 : '' ?></textarea></div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
													<div id="contenedor_4" class="contenedor_campo d-none">
														<div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Por qué es importante?</div>
														<div class="rectangle"><textarea class="textarea_rectangle campo_texto" id="campo_4" name="pregunta_4" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_4 : '' ?></textarea></div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
													<div id="contenedor_5" class="contenedor_campo d-none">
														<div class="circle" style="padding-top: 35px; background-image: url(<?= Url::to('@web/images/Imagen2.png') ?>); background-repeat: no-repeat; background-size: contain;">¿Que impacto tiene?</div>
														<div class="rectangle"><textarea class="textarea_rectangle campo_texto" id="campo_5" name="pregunta_5" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $proposito ? $proposito->pregunta_5 : '' ?></textarea></div>
													</div>
												</div>
											</div>

										</div>
									</div>

									<div class="form-group row">
										<div class="col-lg-6 text-left">
											<a href="<?= Url::to(['mision/mision']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>

											<?php
											if($tipo_usuario == 1){ ?>
												<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
											<?php } ?>

										</div>
										<?php ActiveForm::end(); ?>
										<div class="col-lg-6 text-right">
						          <form action="sig-seccion" method="post">
						            <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-mision" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
						          </form>
						        </div>
									</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
