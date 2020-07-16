<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$session = Yii::$app->session;

$this->registerCssFile('@web/plantilla_2/plugins/switchery/css/switchery.min.css');
$this->registerCssFile('@web/css/canvas/lienzo.css');

$this->registerJsFile('@web/plantilla_2/plugins/switchery/js/switchery.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/canvas/lienzo.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Preguntas';

// $this->params['breadcrumbs'][] = 'Canvas';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'canvas/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="sesion" value="<?= $session['tipo'] ?>">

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
					<?php foreach ($area_1->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_1" href="javascript:void(0)" onclick="prepararAviso('1');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_2->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_2" href="javascript:void(0)" onclick="prepararAviso('2');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_3->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_3" href="javascript:void(0)" onclick="prepararAviso('3');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_4->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_4" href="javascript:void(0)" onclick="prepararAviso('4');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_5->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_5" href="javascript:void(0)" onclick="prepararAviso('5');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_6->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_6" href="javascript:void(0)" onclick="prepararAviso('6');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_7->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_7" href="javascript:void(0)" onclick="prepararAviso('7');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_8->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_8" href="javascript:void(0)" onclick="prepararAviso('8');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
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
					<?php foreach ($area_9->obtenerRespuestas() as $respuesta) {
						echo '<p class="fuente_respuesta_canvas mb-1">'.$respuesta->respuesta.'</p>';
					} ?>
				</div>
				<a id="btn_editar_area_9" href="javascript:void(0)" onclick="prepararAviso('9');" class="btn btn-success btn-sm btn_editar_canvas"><i class="fa fa-pencil"></i></a>
			</div>
		</div>
    </div>

    <div class="col-lg-12 diagnostico_2btn">
      <div class="btn-group float-sm-right mr-1">
        <form action="obtener-preg-resp" method="post">
          <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-canv" <?= $bandera == 0 ? 'enabled' : 'disabled'?> >Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
        </form>
      </div>
    </div>
</div>

<!--Aviso Modal -->
<div class="modal fade" id="modalAviso">
	<div class="modal-dialog modal-sm">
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
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_preparar_editar" href="javascript:void(0)" onclick="prepararEditar();" class="btn btn-success"><i class="fa fa-check"></i> Entendido</a>
				<input type="hidden" id="valor_ocultar_aviso" value="0">
			</div>
		</div>
	</div>
</div>
<!--Aviso Modal -->

<!--Editar Modal -->
<div class="modal fade" id="modalConfirmarEditar">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['canvas/editar-respuestas'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_editar" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body body_canvas_respuestas">
					<h6>Las siguientes preguntas solo ejemplifican el contenido de tu respuesta:</h6>
					<ul id="listado_preguntas">
					</ul>
					<table class="table table-hover table-respuestas">
						<thead>
							<tr>
								<th scope="col" class="borde_resaltado">Respuesta</th>
								<th scope="col" class="borde_resaltado"></th>
							</tr>
						</thead>
						<tbody id="tbody_editar">

						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<a href="javascript:void(0)" onclick="mostrarAviso();" id="btn_mostrar_aviso" class="btn btn-primary"><i class="fa fa-search"></i> Mostrar explicación</a>
					<a href="javascript:void(0)" onclick="agregarFila();" class="btn btn-warning"><i class="fa fa-plus"></i> Nueva respuesta</a>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_editar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
					<input type="hidden" id="id_area_editar" name="id_area_editar" value="0">
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Editar Modal -->
