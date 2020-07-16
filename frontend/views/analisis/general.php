<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/analisis/general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/analisis/reporte.css');


$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_resultados_respuesta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas2 = ListView::begin([
    'dataProvider' => $respuestas2DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_resultados_respuesta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas3 = ListView::begin([
    'dataProvider' => $respuestas3DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_resultados_respuesta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


$widgetRespuestas4 = ListView::begin([
    'dataProvider' => $respuestas4DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_resultados_respuesta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Resultados generales';
//
// $this->params['breadcrumbs'][] = 'Resultados generales';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'analisis/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
  <form action="/analisis/general" method="post">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '1' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-1"><i class="fa fa-users"></i> <span class="hidden-xs"><?= $entorno_1->nombre ?></span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '2' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-2"><i class="fa fa-usd"></i> <span class="hidden-xs"><?= $entorno_2->nombre ?></span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '3' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-3"><i class="fa fa-mobile"></i> <span class="hidden-xs"><?= $entorno_3->nombre ?></span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '4' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-4"><i class="fa fa-industry"></i> <span class="hidden-xs"><?= $entorno_4->nombre ?></span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">

					<div id="tabe-1" class="container tab-pane <?= $seccion == '1' ? 'active' : 'fade' ?>">
						<div class="row">

							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_1->preguntas ?><?= $entorno_1->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_1->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_1->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_1->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_1->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_1->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset"></th>
												<th scope="col" class="white_space_unset">Respuesta</th>
												<th scope="col" class="white_space_unset">Canvas</th>
												<th scope="col" class="white_space_unset">BSC</th>
												<th scope="col" class="white_space_unset">Probabilidad</th>
												<th scope="col" class="white_space_unset">Impacto</th>
												<th scope="col" class="white_space_unset">Indice de riesgo</th>
												<th scope="col" class="white_space_unset"></th>
											</tr>
										</thead>
										<tbody>
											<?= $widgetRespuestas1->renderItems(); ?>
										</tbody>
									</table>
								</div>
							</div>

							<div class="col-lg-12">
								<div class="btn-group float-sm-right">
									<a href="javascript:void(0)" class="btn btn-success waves-effect waves-light btnNext">Continuar <i class="fa fa-arrow-right ml-1"></i></a>
								</div>
							</div>
						</div>
					</div>
					<div id="tabe-2" class="container tab-pane <?= $seccion == '2' ? 'active' : 'fade' ?>">
						<div class="row">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_2->preguntas ?><?= $entorno_2->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_2->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_2->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_2->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_2->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_2->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset"></th>
												<th scope="col" class="white_space_unset">Respuesta</th>
												<th scope="col" class="white_space_unset">Canvas</th>
												<th scope="col" class="white_space_unset">BSC</th>
												<th scope="col" class="white_space_unset">Probabilidad</th>
												<th scope="col" class="white_space_unset">Impacto</th>
												<th scope="col" class="white_space_unset">Indice de riesgo</th>
												<th scope="col" class="white_space_unset"></th>
											</tr>
										</thead>
										<tbody>
											<?= $widgetRespuestas2->renderItems(); ?>
										</tbody>
									</table>
								</div>
							</div>

							<div class="col-lg-12">
								<div class="btn-group float-sm-right">
									<a href="javascript:void(0)" class="btn btn-success waves-effect waves-light btnNext">Continuar <i class="fa fa-arrow-right ml-1"></i></a>
								</div>

								<div class="btn-group float-sm-right mr-1">
									<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								</div>
							</div>
						</div>
					</div>
					<div id="tabe-3" class="container tab-pane <?= $seccion == '3' ? 'active' : 'fade' ?>">
						<div class="row">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_3->preguntas ?><?= $entorno_3->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_3->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_3->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_3->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_3->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_3->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset"></th>
												<th scope="col" class="white_space_unset">Respuesta</th>
												<th scope="col" class="white_space_unset">Canvas</th>
												<th scope="col" class="white_space_unset">BSC</th>
												<th scope="col" class="white_space_unset">Probabilidad</th>
												<th scope="col" class="white_space_unset">Impacto</th>
												<th scope="col" class="white_space_unset">Indice de riesgo</th>
												<th scope="col" class="white_space_unset"></th>
											</tr>
										</thead>
										<tbody>
											<?= $widgetRespuestas3->renderItems(); ?>
										</tbody>
									</table>
								</div>
							</div>

							<div class="col-lg-12">
								<div class="btn-group float-sm-right">
									<a href="javascript:void(0)" class="btn btn-success waves-effect waves-light btnNext">Continuar <i class="fa fa-arrow-right ml-1"></i></a>
								</div>

								<div class="btn-group float-sm-right mr-1">
									<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								</div>
							</div>
						</div>
					</div>
					<div id="tabe-4" class="container tab-pane <?= $seccion == '4' ? 'active' : 'fade' ?>">
						<div class="row">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_4->preguntas ?><?= $entorno_4->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_4->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_4->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_4->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_4->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_4->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset"></th>
												<th scope="col" class="white_space_unset">Respuesta</th>
												<th scope="col" class="white_space_unset">Canvas</th>
												<th scope="col" class="white_space_unset">BSC</th>
												<th scope="col" class="white_space_unset">Probabilidad</th>
												<th scope="col" class="white_space_unset">Impacto</th>
												<th scope="col" class="white_space_unset">Indice de riesgo</th>
												<th scope="col" class="white_space_unset"></th>
											</tr>
										</thead>
										<tbody>
											<?= $widgetRespuestas4->renderItems(); ?>
										</tbody>
									</table>
								</div>
							</div>

							<div class="col-lg-6">
                <div class="btn-group float-sm-left">
									<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								</div>

								<div class="btn-group float-sm-left ml-2">
									<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
								</div>
            </form>

							</div>
              <div class="col-lg-6 text-right">
                <form action="sig-seccion" method="post">
                    <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-ag" <?= $bandera == 4 ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
                </form>
              </div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

</div>
