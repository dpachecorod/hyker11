<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/canvas-futuro/preguntas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetPreguntas = ListView::begin([
    'dataProvider' => $preguntasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_pregunta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Pregunta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Preguntas';

$this->params['breadcrumbs'][] = 'Canvas';
$this->params['breadcrumbs'][] = $area->nombre;
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/index';
$this->params['ruta_breadcrumbs'][] = 'canvas-futuro/areas';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nueva pregunta';

	$this->params['ruta_opciones'][] = 'canvas-futuro/nueva-pregunta?id='.$area->id;

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nueva-pregunta';
// }
?>
<div class="row">
	<div class="col-lg-12 text-right">
	    <?= $widgetPreguntas->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col">Pregunta</th>
  				<th scope="col"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetPreguntas->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar pregunta</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar la pregunta <b id="contenedor_pregunta"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['canvas-futuro/eliminar-pregunta', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
