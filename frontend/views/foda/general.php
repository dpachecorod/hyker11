<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerCssFile('@web/css/foda/general.css');
$this->registerJsFile('@web/js/foda/general.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_resultados_respuestas',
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
    'itemView' => '_resultados_respuestas',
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
    'itemView' => '_resultados_respuestas',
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
    'itemView' => '_resultados_respuestas',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Resultados';
//
// $this->params['breadcrumbs'][] = 'Resultados generales';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'foda/generales';
// $this->params['ruta_breadcrumbs'][] = '';

?>
<input type="hidden" id="seccion" value="<?= $seccion ?>">
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
  <form action="/foda/general" method="post" class="form_resultados">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '1' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-1"><i class="fa fa-thumbs-up"></i> <span class="hidden-xs">Fortalezas</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '2' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-2"><i class="fa fa-heart"></i> <span class="hidden-xs">Oportunidades</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '3' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-3"><i class="fa fa-thumbs-down"></i> <span class="hidden-xs">Debilidades</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '4' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-4"><i class="fa fa-exclamation-triangle"></i> <span class="hidden-xs">Amenazas</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">

					<div id="tabe-1" class="container tab-pane <?= $seccion == '1' ? 'active' : 'fade' ?>">
						<div class="row">

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset">Contenido</th>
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

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset">Contenido</th>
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

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset">Contenido</th>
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

							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset">Contenido</th>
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
									<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
								</div>

								<div class="btn-group float-sm-left mr-1">
									<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								</div>
							</div>
              </form>
              <div class="col-lg-6">
                <div class="btn-group float-right">
                  <form action="sig-seccion" method="post">
                    <!-- <a href='/competencias/instrucciones' class="btn btn-primary a_icon"> Siguiente sección <i class="icon-arrow-right-circle icons"></i></a> -->
                    <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-foda" <?= $bandera == 4 ? 'enabled' : 'disabled' ?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
                  </form>
                </div>
              </div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

</div>
