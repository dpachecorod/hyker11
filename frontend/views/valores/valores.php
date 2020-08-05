<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/valores/valores.css');

$this->registerJsFile('@web/js/valores/valores.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Lista de valores';

$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'valores/instrucciones';

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
?>

<div class="row mb-4">
	<div class="col-sm-12">
		<div class="alert alert-outline-warning alert-dismissible mb-0 fondo_blanco" role="alert">
		   	<button type="button" class="close" data-dismiss="alert">&times;</button>
			<div class="alert-icon">
			 	<i class="fa fa-exclamation-triangle"></i>
			</div>
			<div class="alert-message letra_negra">
			  	<span>Para continuar con la sección "¿Como los aplicarías?" deberás completar cada valor y su definición.</span>
			</div>
	  	</div>
	</div>
</div>

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['valores/valores']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Lista de valores</span></a>
					</li>
					<li class="nav-item">
						<?php
						if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) { ?>
							<a class="nav-link" id="btn_aplicar" onclick="myFunction(this)"><i class="icon-user"></i> <span class="hidden-xs">¿Como los aplicarías?</span></a>
						<?php }
						else { ?>
							<a class="nav-link" href="<?= Url::to(['valores/aplicar']) ?>" id="btn_aplicar"><i class="icon-user"></i> <span class="hidden-xs">¿Como los aplicarías?</span></a>
						<?php }?>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['valores/resumen']) ?>" id="btn_resumen"><i class="icon-user"></i> <span class="hidden-xs">Resumen</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="seccion-1" class="container tab-pane active">
						<div class="row">
							<div class="col-lg-12 mt-3">
								<?php $form = ActiveForm::begin(['id' => 'valoresForm', 'action' => ['valores/guardar-valores'], 'enableClientScript' => false]); ?>
									<?php for ($i=1; $i <= $cantidad_valores; $i++) { ?>
										<div class="row">
											<div class="form-group col-lg-6">
												<label class="form-control-label">Valor <?= $i ?></label>
												<input type="text" data-id="<?= $i ?>" class="form-control campo_valor" name="valor[]" value="<?= $valor[$i - 1] ?>" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled' ?>/>
											</div>

											<div class="form-group col-lg-6">
												<label class="form-control-label">Definición <?= $i ?></label>
												<textarea class="form-control campo_definicion" data-id="<?= $i ?>" name="definicion[]" rows="3" <?= $tipo_usuario == 2 ? 'disabled' : 'enabled' ?>><?= $definicion[$i - 1] ?></textarea>
												<input type="hidden" name="id[]" value="<?= $id[$i - 1] ?>">
											</div>
										</div>
									<?php } ?>

									<div class="form-group row mt-3">
										<div class="col-lg-12 text-right">
											<?php
												if($tipo_usuario == 1){ ?>
													<button type="button" id="btn_guardar_continuar" class="btn btn-success" name="guardar" onclick="myFunction(this)">Guardar y continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php }
												if($tipo_usuario == 2) { ?>
													<button type="button" id="btn_continuar" class="btn btn-success btnNext" name="guardar" onclick="myFunction(this)">Continuar <i class="fa fa-arrow-right ml-1"></i></button>
											<?php } ?>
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
        <div class="row">
					<div class="col-md-6">
						<label id="lblV" for=""></label>
					</div>
  				<div class="col-md-6">
  					<label id="lblD" for=""></label>
  				</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="sendData()">Guardar y continuar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="valoresModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">¡Precaución!</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
				<label id="lblSB2" for=""></label> <br>
        <div class="row">
					<div class="col-md-6">
						<label id="lblV2" for=""></label>
					</div>
  				<div class="col-md-6">
  					<label id="lblD2" for=""></label>
  				</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
				<a href="<?= Url::to(['valores/aplicar']) ?>" class="btn btn-success">Continuar</a>

      </div>
    </div>
  </div>
</div>
