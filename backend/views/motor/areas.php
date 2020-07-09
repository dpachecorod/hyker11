<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/motor/areas.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Áreas';

$this->params['breadcrumbs'][] = 'Motor económico';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/index';
$this->params['ruta_breadcrumbs'][] = '';

// if(isset($session['permisos'][7])){
	$this->params['opciones'][] = 'Nueva área';

	$this->params['ruta_opciones'][] = 'motor/nueva';

	$this->params['icono_opciones'][] = 'fa fa-plus';

  $this->params['data-accion'][] = 'nueva';
// }

?>
<div class="row">
	<div class="col-lg-12 text-right">
		<?= $widgetAreas->renderPager() ?>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset"><i class="fa fa-user"></i> <span>Nombre</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-pencil-square-o"></i> <span>Indicadores</span></th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetAreas->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar área</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el área <b id="contenedor_area"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['motor/eliminar', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->
