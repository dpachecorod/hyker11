<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/plantilla_2/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css');
$this->registerCssFile('@web/css/seguimiento/seguimiento.css');

$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/moment.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/seguimiento/seguimiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetIniciativas = ListView::begin([
    'dataProvider' => $iniciativasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_iniciativa',
    'viewParams' => [
    	'usuarios' => $usuarios,
    ],
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'col-md-12'
    ],
    'summary' => 'Iniciativa {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Objetivos estratégicos';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = '';

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

if($tipo_usuario == 1){
    $this->params['opciones'][] = 'Reporte Resultados';
    $this->params['ruta_opciones'][] = 'seguimiento/resumen-resultados';
    $this->params['id_opciones'][] = '';
    $this->params['icono_opciones'][] = 'fa fa-bar-chart';
}

$id_usuario = \Yii::$app->user->getIdentity()->id;

?>
<input type="hidden" id="id_usuario" value="<?= $id_usuario ?>">

<div class="row contenedor_paginas">
    <div class="col-md-6 contenedor_boton_pagina">
        <a href="<?= Url::to(['seguimiento/calendario']) ?>" class="btn_pagina">Objetivos e iniciativas</a>
    </div>
    <div class="col-md-6 contenedor_boton_pagina pagina_activa">
        <a href="<?= Url::to(['seguimiento/seguimiento']) ?>" class="btn_pagina btn_activo">Resultados clave</a>
    </div>
</div>

<?php $form = ActiveForm::begin(['action' => ['seguimiento/guardar-seguimiento'], 'enableClientScript' => false]); ?>
    <input type="hidden" id="semana_actual" value="<?= ltrim(date('W'), '0').'-'.date('Y') ?>">
	<div class="row">
		<?= $widgetIniciativas->renderItems(); ?>
	</div>

	<div class="row">
		<div class="col-md-12 text-right">
			<button type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
		</div>
	</div>
<?php ActiveForm::end(); ?>

<!-- Modal -->
<div class="modal fade" id="modal_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h4 class="modal-title arch-modal" id="modal_title"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
					<div class="card arch-card">
					  <div class="card-body">
							<h6 id="modal_subtitle"></h6>
							<hr class="arch">
							<h6>Observaciones: </h6>
							<textarea class="form-control" id="observacion" name="observacion" rows="8" cols="55"></textarea>
							<input type="hidden" id="id_resultado_modal" name="id_resultado">
					  </div>
					</div>
      </div>
      <div class="modal-footer arch-modal-footer">
				<div class="row" style="width: -webkit-fill-available!important">
					<div class="col-lg-12 ">
						<h5 id="msj" style="visibility: hidden"></h5>
						<h5 id="msj_observ" style="visibility: hidden"></h5>
						<div class="input-group mb-3">
								<select id="mySelect" style="visibility: hidden">
							  </select>
							  <div class="input-group-append">
									<button type="button" id="btn_borrar" class="btn btn-danger" onclick="borrarOpcion()" data-cl="1" name="button" style="visibility: hidden"><i aria-hidden="true" class="fa fa-trash"></i></button>
							  </div>
                <div class="input-group-append">
									<button type="button" id="btn_ver" class="btn btn-warning" onclick="abrirImg()" data-cl="1" style="visibility: hidden" name="button" ><i aria-hidden="true" class="fa fa-eye"></i></button>
							  </div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="btn-group float-sm">
							<form enctype="multipart/form-data" action="" method="POST">
							    <input type="file" name="file[]" id="modal_file" multiple class="d-none"/>
									<a href="javascript:void(0)" id="btn_abrir_input_archivos" class="btn btn-primary">Agregar archivos</a>
							</form>
						</div>
						<div class="btn-group float-sm">
							<button id="guardar_archivos" type="button" onclick="guardar_archivos_modal()" name="guardar-archivo-modal" class="btn btn-success">Guardar</button>
						</div>
					</div>
				</div>
      </div>
    </div>
  </div>
</div>
