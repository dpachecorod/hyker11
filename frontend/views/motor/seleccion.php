<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

//$this->registerCssFile('@web/plantilla_2/plugins/notifications/css/lobibox.min.css');

//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/lobibox.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerJsFile('@web/plantilla_2/plugins/notifications/js/notifications.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/motor/seleccion.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetAreas = ListView::begin([
    'dataProvider' => $areasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_area',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'col-sm-12 col-md-4',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetNuevasAreas = ListView::begin([
    'dataProvider' => $nuevasAreasDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_nueva_area',
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'col-sm-12 col-md-4',
    ],
    'summary' => 'Área {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Motor económico';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'motor/instrucciones';

// echo "<pre>";
// print_r(\Yii::$app->user->getIdentity()->obtenerPlaneacion());
// exit();
?>

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['motor/seleccion']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Selección de áreas</span></a>
					</li>

					<li class="nav-item">
						<a id="a_indicadores" class="nav-link" href="<?= Url::to(['motor/indicadores']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Indicadores por área</span></a>
					</li>

					<li class="nav-item">
						<a id="a_motor" class="nav-link" href="<?= Url::to(['motor/motor']) ?>"><i class="icon-user"></i> <span class="hidden-xs">Motor económico</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
                    <?php if ($tipoUsuario == 1) { ?>
                        <div id="tabe-12" class="container tab-pane active">
  						    <?php $form = ActiveForm::begin(['action' => ['motor/guardar-areas'], 'enableClientScript' => false]); ?>
    							<h6 class="mt-3"><?= $pregunta_duda_1->pregunta ?><?= $pregunta_duda_1->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$pregunta_duda_1->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$pregunta_duda_1->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
    							<?php if($pregunta_duda_1->tieneInstrucciones()){ ?>
    								<div id="collapse-duda-<?= $pregunta_duda_1->id ?>" class="collapse mb-3" data-parent="#tabe-12">
    				                    <?= $pregunta_duda_1->instrucciones ?>
    				                </div>
    			                <?php } ?>
    			                <div class="row mt-4">
    			                	<button type="button" id="btn_nueva_area" class="btn btn-success"><i class="zmdi zmdi-plus"></i> Nueva área</button>
    			                </div>
    		              		<div class="row mt-4" id="contenedor_areas">
    			              		<?= $widgetAreas->renderItems(); ?>
    			              		<?= $widgetNuevasAreas->renderItems(); ?>
    		              		</div>
    	              			<div class="form-group row mt-3">
    								<div class="col-lg-12 text-right">
    									<button type="submit" id="btn_guardar_continuar" class="btn btn-success" name="guardar"<?= count($respuestas_areas_motor) > 0 ? '' : ' disabled' ?>>Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
    								</div>
    							</div>
    						<?php ActiveForm::end(); ?>
                        </div>
                    <?php } else { ?>
                        <div id="tabe-11" class="container tab-pane active">
                            <form class="" action="/motor/indicadores">
                                <div class="row mt-4" id="contenedor_areas">
                                    <?= $widgetAreas->renderItems(); ?>
                                    <?= $widgetNuevasAreas->renderItems(); ?>
                                </div>
                                <div class="col-lg-12 text-right">
                                    <button type="submit" id="btn_guardar_continuar" class="btn btn-success" name="guardar">Continuar <i class="fa fa-arrow-right ml-1"></i></button>
                                </div>
                            </form>
					   </div>
                    <?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!--Nueva Modal -->
<div class="modal fade" id="modalNuevaArea">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Agregar una nueva área</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card p-3">
					<div class="row">
						<div class="form-group col-lg-12">
							<label class="col-form-label form-control-label">Nueva área:</label>
							<input type="text" class="form-control" id="campo_area">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<button id="btn_guardar_area" type="button" class="btn btn-success"><i class="fa fa-check-square-o"></i> Guardar</button>
			</div>
		</div>
	</div>
</div>
<!--Nueva Modal -->
