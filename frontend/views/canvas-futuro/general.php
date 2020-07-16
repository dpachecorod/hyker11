<?php

use yii\helpers\Url;
use common\models\RespuestasCanvas;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/plantilla_2/plugins/switchery/css/switchery.min.css');
$this->registerCssFile('@web/css/canvas-futuro/general.css');

$this->registerJsFile('@web/plantilla_2/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/canvas-futuro/general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Preguntas';
//
// $this->params['breadcrumbs'][] = 'Canvas Futuro';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'canvas-futuro/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row mb-4 main_row">
	<div class="col-sm-12">
		<div class="alert alert-outline-warning alert-dismissible mb-0 fondo_blanco" role="alert">
		   	<button type="button" class="close" data-dismiss="alert">&times;</button>
			<div class="alert-icon">
			 	<i class="fa fa-exclamation-triangle"></i>
			</div>
			<div class="alert-message letra_negra">
			  	<span>Al presionar el botón verde <a href="javascript:void(0)" class="btn btn-success btn-sm"><i class="fa fa-pencil"></i></a> en cada una de las áreas del canvas, podrás editar las respuestas.</span>
			</div>
	  	</div>
	</div>
</div>

<?php $form = ActiveForm::begin(['action' => ['canvas-futuro/general'], 'enableClientScript' => false]); ?>
	<div class="row">
	    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
	  		<div class="card altura_total">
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
						<?php foreach ($area_1->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
									 		$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_1_<?= $respuesta->id ?>" name="elementos[1][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>/>
														<label for="area_1_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
										<p class="fuente_respuesta_canvas mb-1">
											<div class="icheck-material-primary">
												<input type="checkbox" id="area_1_<?= $respuesta->id ?>" name="elementos[1][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>/>
												<label for="area_1_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
											</div>
										</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
	  		<div class="card altura_media">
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
						<?php foreach ($area_2->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_2_<?= $respuesta->id ?>" name="elementos[2][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_2_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_2_<?= $respuesta->id ?>" name="elementos[2][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_2_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>

			<div class="card altura_media">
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
						<?php foreach ($area_3->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_3_<?= $respuesta->id ?>" name="elementos[3][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_3_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_3_<?= $respuesta->id ?>" name="elementos[3][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_3_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	    <div class="col-sm-12 col-md-4 altura_pilar_canvas">
	  		<div class="card altura_total">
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
						<?php foreach ($area_4->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_4_<?= $respuesta->id ?>" name="elementos[4][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_4_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_4_<?= $respuesta->id ?>" name="elementos[4][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_4_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
	  		<div class="card altura_media">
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
						<?php foreach ($area_5->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_5_<?= $respuesta->id ?>" name="elementos[5][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_5_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_5_<?= $respuesta->id ?>" name="elementos[5][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_5_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>

			<div class="card altura_media">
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
						<?php foreach ($area_6->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_6_<?= $respuesta->id ?>" name="elementos[6][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_6_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_6_<?= $respuesta->id ?>" name="elementos[6][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_6_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	    <div class="col-sm-12 col-md-2 altura_pilar_canvas">
	  		<div class="card altura_total">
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
						<?php foreach ($area_7->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_7_<?= $respuesta->id ?>" name="elementos[7][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_7_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_7_<?= $respuesta->id ?>" name="elementos[7][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_7_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	</div>
	<div class="row mt-3">
	    <div class="col-sm-12 col-md-6">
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
						<p class="fuente_pregunta_canvas mb-1"><?= $area_8->pregunta_fija ?></p>
						<?php foreach ($area_8->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_8_<?= $respuesta->id ?>" name="elementos[8][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_8_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_8_<?= $respuesta->id ?>" name="elementos[8][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_8_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	    <div class="col-sm-12 col-md-6">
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
						<p class="fuente_pregunta_canvas mb-1"><?= $area_9->pregunta_fija ?></p>
						<?php foreach ($area_9->obtenerRespuestasNuevas() as $respuesta) {
										if ($respuesta->id_canvas != 0) {
											$resp_canvas = RespuestasCanvas::find()->where('id = '.$respuesta->id_canvas.' AND eliminado = 0')->one();
											if ($resp_canvas->seleccionada == 1) { ?>
												<p class="fuente_respuesta_canvas mb-1">
													<div class="icheck-material-primary">
														<input type="checkbox" id="area_9_<?= $respuesta->id ?>" name="elementos[9][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
														<label for="area_9_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
													</div>
												</p>
								<?php }
										} else { ?>
											<p class="fuente_respuesta_canvas mb-1">
												<div class="icheck-material-primary">
													<input type="checkbox" id="area_9_<?= $respuesta->id ?>" name="elementos[9][]" value="<?= $respuesta->id ?>" <?= $respuesta->seleccionada == '1' ? ' checked' : '' ?>>
													<label for="area_9_<?= $respuesta->id ?>" class="fuente_respuesta_canvas"><?= $respuesta->respuesta ?></label>
												</div>
											</p>
							<?php }
									} ?>
					</div>
				</div>
			</div>
	    </div>
	</div>

	<div class="row">
		<div class="col-md-12 text-right">
			<div class="btn-group float-sm-">
        <button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
      </div>
			<?php ActiveForm::end(); ?>
			<div class="btn-group float-sm ">
				<form action="sig-seccion" method="post">
					<button type="submit" class="btn btn-primary a_icon m-1" name="sig-seccion-cf" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
				</form>
      </div>
		</div>
	</div>
