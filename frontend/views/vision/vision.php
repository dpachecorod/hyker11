<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerJsFile('@web/js/vision/vision.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/vision/vision.css');

// $this->title = 'Visión';
//
// $this->params['breadcrumbs'][] = 'Visión';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'vision/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';


$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
?>
<input type="hidden" id="id_tipo_cliente" value="<?= $tipo_usuario ?>">

<?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
	<div class="card main_card">
		<div class="card-header bg-warning">Visión a 25 años</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-12" id="contenedor_1">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_1 ?><?= $parametros_vision->instrucciones_1 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-1" aria-expanded="false" aria-controls="collapse-duda-1"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_1 != ''){ ?>
						<div id="collapse-duda-1" class="collapse mb-3" data-parent="#contenedor_1">
		                    <?= $parametros_vision->instrucciones_1 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="vision_25" rows="3" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->vision_25 : '' ?></textarea>
				</div>
			</div>
		</div>
		<div class="card-header bg-warning">Visión a 5 años</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-12" id="contenedor_2">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_2 ?><?= $parametros_vision->instrucciones_2 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-2" aria-expanded="false" aria-controls="collapse-duda-2"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_2 != ''){ ?>
						<div id="collapse-duda-2" class="collapse mb-3" data-parent="#contenedor_2">
		                    <?= $parametros_vision->instrucciones_2 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="vision_5" rows="3" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->vision_5 : '' ?></textarea>
				</div>
			</div>
		</div>
		<div class="card-header bg-warning">¿Cómo nos ven en unos años?</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-12" id="contenedor_3">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_3 ?><?= $parametros_vision->instrucciones_3 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-3" aria-expanded="false" aria-controls="collapse-duda-3"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_3 != ''){ ?>
						<div id="collapse-duda-3" class="collapse mb-3" data-parent="#contenedor_3">
		                    <?= $parametros_vision->instrucciones_3 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="pregunta_1" rows="3" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->pregunta_1 : '' ?></textarea>
				</div>

				<div class="form-group col-lg-12" id="contenedor_4">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_4 ?><?= $parametros_vision->instrucciones_4 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-4" aria-expanded="false" aria-controls="collapse-duda-4"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_4 != ''){ ?>
						<div id="collapse-duda-4" class="collapse mb-3" data-parent="#contenedor_4">
		                    <?= $parametros_vision->instrucciones_4 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="pregunta_2" rows="3"  <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->pregunta_2 : '' ?></textarea>
				</div>

				<div class="form-group col-lg-12" id="contenedor_5">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_5 ?><?= $parametros_vision->instrucciones_5 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-5" aria-expanded="false" aria-controls="collapse-duda-5"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_5 != ''){ ?>
						<div id="collapse-duda-5" class="collapse mb-3" data-parent="#contenedor_5">
		                    <?= $parametros_vision->instrucciones_5 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="pregunta_3" rows="3"  <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->pregunta_3 : '' ?></textarea>
				</div>

				<div class="form-group col-lg-12" id="contenedor_6">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_6 ?><?= $parametros_vision->instrucciones_6 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-6" aria-expanded="false" aria-controls="collapse-duda-6"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_6 != ''){ ?>
						<div id="collapse-duda-6" class="collapse mb-3" data-parent="#contenedor_6">
		                    <?= $parametros_vision->instrucciones_6 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="pregunta_4" rows="3"  <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->pregunta_4 : '' ?></textarea>
				</div>

				<div class="form-group col-lg-12" id="contenedor_7">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_7 ?><?= $parametros_vision->instrucciones_7 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-7" aria-expanded="false" aria-controls="collapse-duda-7"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_7 != ''){ ?>
						<div id="collapse-duda-7" class="collapse mb-3" data-parent="#contenedor_7">
		                    <?= $parametros_vision->instrucciones_7 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="pregunta_5" rows="3"  <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->pregunta_5 : '' ?></textarea>
				</div>
			</div>
		</div>
		<div class="card-header bg-warning">Versión definitiva a 5 años</div>
		<div class="card-body">
			<div class="row">
				<div class="form-group col-lg-12" id="contenedor_8">
					<h6 class="mt-3"><?= $parametros_vision->pregunta_8 ?><?= $parametros_vision->instrucciones_8 != '' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-8" aria-expanded="false" aria-controls="collapse-duda-8"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
					<?php if($parametros_vision->instrucciones_8 != ''){ ?>
						<div id="collapse-duda-8" class="collapse mb-3" data-parent="#contenedor_8">
		                    <?= $parametros_vision->instrucciones_8 ?>
		                </div>
	                <?php } ?>
					<textarea required class="form-control" name="vision" rows="3"  <?= $tipo_usuario == 2 ? 'disabled' : 'enabled'?>><?= $vision ? $vision->vision : '' ?></textarea>
				</div>
			</div>

			<div class="form-group row mt-3">
				<div class="col-lg-6 text-right">
					<?php
						if($tipo_usuario == 1) { ?>
							<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
					<?php } ?>
				</div>
				<?php ActiveForm::end(); ?>
				<div class="col-lg-6 text-left">
					<form action="sig-seccion" method="post">
						<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-vision" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
					</form>
				</div>
			</div>
		</div>
	</div>
