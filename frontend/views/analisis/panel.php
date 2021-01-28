<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/analisis/panel.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerCssFile('@web/css/analisis/panel.css');

$widgetRespuestas0 = ListView::begin([
    'dataProvider' => $respuestas0DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_respuesta_resumen',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$widgetRespuestas1 = ListView::begin([
    'dataProvider' => $respuestas1DataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_respuesta',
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
    'itemView' => '_respuesta',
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
    'itemView' => '_respuesta',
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
    'itemView' => '_respuesta',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Respuesta {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);


// $this->title = 'Respuestas';
//
// $this->params['breadcrumbs'][] = 'Análisis del entorno';
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'analisis/instrucciones';
// $this->params['ruta_breadcrumbs'][] = '';


?>
<input type="hidden" id="sesion" value="<?= $session['tipo'] ?>">

<div class="row main_row">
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
					<li class="nav-item">
						<a class="nav-link<?= $seccion == '5' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-5"><i class="fa fa-list-alt"></i> <span class="hidden-xs">Resúmen</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="tabe-5" class="container tab-pane <?= $seccion == '5' ? 'active' : 'fade' ?>">
						<div class="">
							<div class="col-lg-12 mt-3">
								<div class="card table-responsive-agroup">
									<table class="table table-hover">
										<thead>
											<tr>
												<th scope="col" class="white_space_unset"></th>
												<th scope="col" class="white_space_unset">Entorno</th>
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
											<?= $widgetRespuestas0->renderItems(); ?>
										</tbody>
									</table>
								</div>
							</div>

							<div class="col-lg-12">
                <div class="btn-group float-sm-left">
									<a href="javascript:void(0)" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
								</div>

                <div class="btn-group float-sm-right mr-1">
									<form action="sig-seccion" method="post">
                    <!-- <a href='/foda/instrucciones' class="btn btn-primary a_icon"> Siguiente sección <i class="icon-arrow-right-circle icons"></i></a> -->
                    <button type="submit" class="btn btn-primary a_icon" name="sig-seccion-ag" <?= $bandera == 4 ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
                  </form>
								</div>
							</div>
						</div>
					</div>
					<div id="tabe-1" class="container tab-pane <?= $seccion == '1' ? 'active' : 'fade' ?>">
						<div class="">

							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_1->preguntas ?><?= $entorno_1->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_1->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_1->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_1->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_1->id ?>" class="collapse mb-3" data-parent="#tabe-1">
	                    <?= $entorno_1->instrucciones ?>
	                </div>
                <?php } ?>
	            </div>
							<div class="row">
								<div class="col-lg-6">
								</div>
								<div class="col-lg-6">
									<div class="btn-group float-sm-right">
										<a id="btn_nueva_1" href="javascript:void(0)" onclick="prepararNueva('1', '<?= $entorno_1->nombre ?>');" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nueva respuesta</a>
									</div>
								</div>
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
						<div class="">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_2->preguntas ?><?= $entorno_2->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_2->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_2->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_2->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_2->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_2->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>
							<div class="row">
								<div class="col-lg-6">
								</div>
								<div class="col-lg-6">
									<div class="btn-group float-sm-right">
										<a id="btn_nueva_1" href="javascript:void(0)" onclick="prepararNueva('1', '<?= $entorno_1->nombre ?>');" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nueva respuesta</a>
									</div>
								</div>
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
						<div class="">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_3->preguntas ?><?= $entorno_3->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_3->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_3->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_3->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_3->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_3->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>
							<div class="row">
								<div class="col-lg-6">
								</div>
								<div class="col-lg-6">
									<div class="btn-group float-sm-right">
										<a id="btn_nueva_1" href="javascript:void(0)" onclick="prepararNueva('1', '<?= $entorno_1->nombre ?>');" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nueva respuesta</a>
									</div>
								</div>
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
						<div class="">
							<div class="col-lg-12">
								<h6 class="mt-3"><?= $entorno_4->preguntas ?><?= $entorno_4->tieneInstrucciones() == 'Si' ? ' <button class="btn btn-link shadow-none collapsed p-0 fuente_pregunta_duda" type="button" data-toggle="collapse" data-target="#collapse-duda-'.$entorno_4->id.'" aria-expanded="false" aria-controls="collapse-duda-'.$entorno_4->id.'"><i class="zmdi zmdi-help"></i></button>' : '' ?></h6>
								<?php if($entorno_4->tieneInstrucciones()){ ?>
									<div id="collapse-duda-<?= $entorno_4->id ?>" class="collapse mb-3" data-parent="#tabe-1">
					                    <?= $entorno_4->instrucciones ?>
					                </div>
				                <?php } ?>
				            </div>
							<div class="row">
								<div class="col-lg-6">
								</div>
								<div class="col-lg-6">
									<div class="btn-group float-sm-right">
										<a id="btn_nueva_1" href="javascript:void(0)" onclick="prepararNueva('1', '<?= $entorno_1->nombre ?>');" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nueva respuesta</a>
									</div>
								</div>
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
				</div>
			</div>
		</div>

	</div>
</div>

<!--Nueva Modal -->
<div class="modal fade" id="modalNuevaRespuesta">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['analisis/nueva-respuesta'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_nueva" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card p-3">
						<div class="">
							<div class="form-group col-lg-12">
								<label id="label_respuesta" class="col-form-label form-control-label"></label>
							</div>
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Amenaza u oportunidad</label>
								<select class="form-control single-select" id="id_amenaza_oportunidad_todos" name="id_amenaza_oportunidad">
									<option value="0">Selecciona...</option>
									<option value="1">Amenaza</option>
									<option value="2">Oportunidad</option>
								</select>
							</div>
							<div class="form-group col-lg-12">
								<textarea class="form-control" id="respuesta" name="respuesta" required></textarea>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Como impacta en:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Canvas</label>
								<select class="form-control single-select" id="id_area_canvas" name="id_area_canvas">
									<option value="0">Selecciona...</option>
									<?php foreach ($areas as $area) {
										echo '<option value="'.$area->id.'">'.$area->nombre.'</option>';
									} ?>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Balance ScoreCard (BSC)</label>
								<select class="form-control single-select" id="id_perspectiva" name="id_perspectiva">
									<option value="0">Selecciona...</option>
									<?php foreach ($perspectivas as $perspectiva) {
										echo '<option value="'.$perspectiva->id.'">'.$perspectiva->nombre.'</option>';
									} ?>
								</select>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Califique:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Probabilidad</label>
								<select class="form-control single-select" id="probabilidad" name="probabilidad">
									<option value="0">Selecciona...</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Impacto</label>
								<select class="form-control single-select" id="impacto" name="impacto">
									<option value="0">Selecciona...</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
					<input type="hidden" id="id_seccion" name="id_seccion" value="0">
					<input type="hidden" id="seccion" name="seccion" value="0">
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Nueva Modal -->

<!--Editar Modal -->
<div class="modal fade" id="modalEditarRespuesta">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['analisis/editar-respuesta'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_editar" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card p-3">
						<div class="row">
							<div class="form-group col-lg-12">
								<label id="label_respuesta_editar" class="col-form-label form-control-label"></label>
							</div>
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Amenaza u oportunidad</label>
								<select class="form-control single-select" id="id_amenaza_oportunidad_editar" name="id_amenaza_oportunidad">
									<option value="0">Selecciona...</option>
									<option value="1">Amenaza</option>
									<option value="2">Oportunidad</option>
								</select>
							</div>
							<div class="form-group col-lg-12">
								<textarea class="form-control" id="respuesta_editar" name="respuesta" required></textarea>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Como impacta en:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Canvas</label>
								<select class="form-control single-select" id="id_area_canvas_editar" name="id_area_canvas">
									<?php foreach ($areas as $area) {
										echo '<option value="'.$area->id.'">'.$area->nombre.'</option>';
									} ?>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Balance ScoreCard (BSC)</label>
								<select class="form-control single-select" id="id_perspectiva_editar" name="id_perspectiva">
									<?php foreach ($perspectivas as $perspectiva) {
										echo '<option value="'.$perspectiva->id.'">'.$perspectiva->nombre.'</option>';
									} ?>
								</select>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Califique:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Probabilidad</label>
								<select class="form-control single-select" id="probabilidad_editar" name="probabilidad">
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Impacto</label>
								<select class="form-control single-select" id="impacto_editar" name="impacto">
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
					<input type="hidden" id="id_seccion_editar" name="id_seccion" value="0">
					<input type="hidden" id="id_respuesta" name="id_respuesta" value="0">
					<input type="hidden" id="seccion_editar" name="seccion" value="0">
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Editar Modal -->

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar resuesta</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar la respuesta <b id="contenedor_respuesta"></b> de la sección <b id="contenedor_seccion"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['analisis/eliminar-respuesta', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->

<!--Nueva Todos Modal -->
<div class="modal fade" id="modalNuevaRespuestaTodos">
	<div class="modal-dialog modal-lg">
		<div class="modal-content border-warning">
			<?php $form = ActiveForm::begin(['action' => ['analisis/nueva-respuesta'], 'enableClientScript' => false]); ?>
				<div class="modal-header bg-warning">
					<h5 id="titulo_nueva_todos" class="modal-title text-white"></h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="card p-3">
						<div class="row">
							<div class="form-group col-lg-12">
								<label id="label_respuesta_todos" class="col-form-label form-control-label"></label>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Entorno</label>
								<select class="form-control single-select" id="id_entorno_todos" name="id_entorno">
									<option value="0">Selecciona...</option>
									<?php foreach ($entornos as $entorno) {
										echo '<option value="'.$entorno->id.'">'.$entorno->nombre.'</option>';
									} ?>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Amenaza u oportunidad</label>
								<select class="form-control single-select" id="id_amenaza_oportunidad_todos" name="id_amenaza_oportunidad">
									<option value="0">Selecciona...</option>
									<option value="1">Amenaza</option>
									<option value="2">Oportunidad</option>
								</select>
							</div>

							<div class="form-group col-lg-12">
								<textarea class="form-control" id="respuesta_todos" name="respuesta"></textarea>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Como impacta en:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Canvas</label>
								<select class="form-control single-select" id="id_area_canvas_todos" name="id_area_canvas">
									<option value="0">Selecciona...</option>
									<?php foreach ($areas as $area) {
										echo '<option value="'.$area->id.'">'.$area->nombre.'</option>';
									} ?>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Balance ScoreCard (BSC)</label>
								<select class="form-control single-select" id="id_perspectiva_todos" name="id_perspectiva">
									<option value="0">Selecciona...</option>
									<?php foreach ($perspectivas as $perspectiva) {
										echo '<option value="'.$perspectiva->id.'">'.$perspectiva->nombre.'</option>';
									} ?>
								</select>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-12">
								<label class="col-form-label form-control-label">Califique:</label>
							</div>
						</div>

						<div class="row">
							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Probabilidad</label>
								<select class="form-control single-select" id="probabilidad_todos" name="probabilidad">
									<option value="0">Selecciona...</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>

							<div class="form-group col-lg-6">
								<label class="col-form-label form-control-label">Impacto</label>
								<select class="form-control single-select" id="impacto_todos" name="impacto">
									<option value="0">Selecciona...</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
					<button id="btn_guardar" type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i> Guardar</button>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
	</div>
</div>
<!--Nueva Todos Modal -->
