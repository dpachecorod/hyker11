<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/motor/indicadores.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetIndicadores = ListView::begin([
    'dataProvider' => $indicadoresDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_indicador',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Indicador {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Indicadores';

$this->params['breadcrumbs'][] = 'Áreas';
$this->params['breadcrumbs'][] = $area->nombre;
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/areas';
$this->params['ruta_breadcrumbs'][] = 'motor/areas';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nuevo indicador';

	$this->params['ruta_opciones'][] = 'motor/nuevo-indicador?id='.$area->id;

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nuevo-indicador';
// }

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetIndicadores->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset">Nombre</th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetIndicadores->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar indicador</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el indicador <b id="contenedor_indicador"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['motor/eliminar-indicador', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
