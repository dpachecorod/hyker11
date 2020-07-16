<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/plantilla_2/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css');
$this->registerCssFile('@web/css/seguimiento/asignacion.css');

$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/js/moment.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/plantilla_2/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/seguimiento/asignacion.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerJsFile('@web/js/seguimiento/calendario.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/seguimiento/calendario.css');

$widgetObjetivos = ListView::begin([
    'dataProvider' => $objetivosDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_objetivo_normal',
    'viewParams' => [
    	'usuarios' => $usuarios,
    	'planeacion_meses' => $planeacion_meses,
    ],
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Objetivo {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

// $this->title = 'Seguimiento de objetivos';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = '';

$id_usr = \Yii::$app->user->getIdentity()->id;
?>

<input type="hidden" id="tipo_usuario" value="<?= $tipo_usuario ?>">
<input type="hidden" id="maximo_meses" value="<?= count($planeacion_meses) ?>">
<input id="id_usuario" type="hidden" name="" value="<?= $id_usr ?>">

<div class="row contenedor_paginas main_row">
	<div class="col-md-6 contenedor_boton_pagina pagina_activa">
		<a href="<?= Url::to(['seguimiento/calendario']) ?>" class="btn_pagina btn_activo">Objetivos e iniciativas</a>
	</div>
	<div class="col-md-6 contenedor_boton_pagina">
		<a href="<?= Url::to(['seguimiento/seguimiento']) ?>" class="btn_pagina">Resultados clave</a>
	</div>
</div>

<?php $form = ActiveForm::begin(['action' => ['seguimiento/guardar-calendario'], 'enableClientScript' => false]); ?>
	<div class="card">
		<div class="table-responsive">
			<table class="table table-hover">
				<thead>
					<tr>
						<th scope="col" class="columna_objetivo_compresa">
              Objetivo
              <button id="1" class="btn btn-link shadow-none p-0 fuente_pregunta_duda" onclick="instruccionesCal(1)" type="button">
                <i class="zmdi zmdi-help"></i>
              </button>
            </th>
						<th scope="col" class="columna_indicador">Indicador y responsable
              <button id="2" class="btn btn-link shadow-none p-0 fuente_pregunta_duda" onclick="instruccionesCal(2)" type="button">
                <i class="zmdi zmdi-help"></i>
              </button>
            </th>
						<th scope="col">Meta global
              <button id="3" class="btn btn-link shadow-none p-0 fuente_pregunta_duda" onclick="instruccionesCal(3)" type="button">
                <i class="zmdi zmdi-help"></i>
              </button>
            </th>
						<?php
							$meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
							foreach ($planeacion_meses as $planeacion_mes) { ?>
								<th scope="col" class="columna_mes"><?= $meses[$planeacion_mes->mes].' - '.$planeacion_mes->ano ?>
                  <button id="4" class="btn btn-link shadow-none p-0 fuente_pregunta_duda" onclick="instruccionesCal(4)" type="button">
                    <i class="zmdi zmdi-help"></i>
                  </button>
                </th>
						<?php } ?>
						<th scope="col" class="columna_mes">Total
              <button id="5" class="btn btn-link shadow-none p-0 fuente_pregunta_duda" onclick="instruccionesCal(5)" type="button">
                <i class="zmdi zmdi-help"></i>
              </button>
            </th>
					</tr>
				</thead>
				<tbody>
					<?= $widgetObjetivos->renderItems(); ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12 text-right">
			<button id="guardar_calendario" type="submit" class="btn btn-success waves-effect waves-light m-1" name="guardar">Guardar</button>
		</div>
	</div>
<?php ActiveForm::end(); ?>


<!-- Modal -->
<div class="modal fade" id="instruccionesM" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header modalTitle">
        <h4 class="modal-title textTitle" id="ModalLabel"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body modalInst">

        <h6 id="ModalBody"></h6>
      </div>
    </div>
  </div>
</div>
