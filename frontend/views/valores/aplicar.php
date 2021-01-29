<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/valores/valores.css');

$this->registerJsFile('@web/js/valores/aplicar.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = '¿Como los aplicarías?';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'valores/instrucciones';

?>

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link menu" href="<?= Url::to(['valores/valores']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Lista de valores</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link menu active" href="<?= Url::to(['valores/aplicar']) ?>"><i class="icon-user"></i> <span class="hidden-xs">¿Como los aplicarías?</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link menu" href="<?= Url::to(['valores/resumen']) ?>" id="btn_resumen"><i class="icon-user"></i> <span class="hidden-xs">Resumen</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="seccion-2" class="container tab-pane active">
						<div class="row">
							<div class="col-lg-12 mt-3">
								<?php $form = ActiveForm::begin(['id' => 'aplicarForm','action' => ['valores/guardar-reflexion'], 'enableClientScript' => false]); ?>
									<div class="row">
										<div class="col-md-3">
											<div class="tabs-vertical tabs-vertical-warning">
												<ul class="nav nav-tabs flex-column">
													<?php foreach ($valores as $key_valor => $valor) { ?>
														<li class="nav-item">
															<a class="nav-link py-4<?= $key_valor == '0' ? ' active' : '' ?>" data-toggle="tab" href="#tabe-<?= $valor['id_valor'] ?>"><span class="hidden-xs"><?= $valor['valor'] ?></span></a>
														</li>
													<?php } ?>
												</ul>
											</div>
										</div>
										<div class="col-md-9">
											<!-- Tab panes -->
											<div class="tab-content">
												<?php
												// echo "<pre>";
												// print_r($valores);
												// exit();
												foreach ($valores as $key_valor => $valor) { ?>
													<div id="tabe-<?= $valor['id_valor'] ?>" class="container tab-pane<?= $key_valor == '0' ? ' active' : ' fade' ?>">
														<!-- <div class="row"> -->
															<div class="form-group col-lg-12">
																<label class="form-control-label">¿Como aplicarias este valor con tus clientes?</label>
																<textarea class="form-control campo_valor" name="clientes[]" rows="2"><?= $valor['clientes'] ?></textarea>
															</div>

															<div class="form-group col-lg-12">
																<label class="form-control-label">¿Como aplicarias este valor con tus proveedores?</label>
																<textarea class="form-control campo_valor" name="proveedores[]" rows="2"><?= $valor['proveedores'] ?></textarea>
															</div>

															<div class="form-group col-lg-12">
																<label class="form-control-label">¿Como aplicarias este valor con tus colaboradores?</label>
																<textarea class="form-control campo_valor" name="colaboradores[]" rows="2"><?= $valor['colaboradores'] ?></textarea>
																<input type="hidden" name="id[]" value="<?= $valor['id'] ? $valor['id']:'0' ?>">
																<input type="hidden" name="id_valor[]" value="<?= $valor['id_valor'] ?>">
															</div>
														<!-- </div> -->
													</div>
												<?php } ?>
											</div>
										</div>
									</div><!--End Row-->

									<div class="form-group row mt-3">
										<div class="col-lg-12 text-right">
											<a href="<?= Url::to(['valores/valores']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
											<button type="button" class="btn btn-success" name="guardar" onclick="myFunction();">Guardar y continuar</button>
										</div>
									</div>
								<?php ActiveForm::end(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Modal -->
<div class="modal fade" id="valoresModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">¡Precaución!</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
				<label id="lblSB" for=""></label> <br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="sendData()">Guardar y continuar</button>
      </div>
    </div>
  </div>
</div>
