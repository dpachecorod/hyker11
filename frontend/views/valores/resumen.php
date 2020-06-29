<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/valores/resumen.css');

$this->registerJsFile('@web/js/valores/valores.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$this->registerCssFile('@web/css/valores/resumen.css');
$this->registerJsFile('@web/js/valores/resumen.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Resumen';
//
// $this->params['breadcrumbs'][] = $this->title;
//
// $this->params['ruta_breadcrumbs'][] = 'valores/resumen';
?>
<input type="hidden" id="id_tipo_cliente" value="<?= \Yii::$app->user->getIdentity()->id_tipo_cliente ?>">

<div class="row main_row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<ul class="nav nav-tabs nav-tabs-info nav-justified">
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['valores/valores']) ?>"><i class="icon-home"></i> <span class="hidden-xs">Lista de valores</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['valores/aplicar']) ?>"><i class="icon-user"></i> <span class="hidden-xs">¿Como los aplicarías?</span></a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" href="<?= Url::to(['valores/resumen']) ?>" id="btn_resumen"><i class="icon-user"></i> <span class="hidden-xs">Resumen</span></a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content">
					<div id="seccion-2" class="container tab-pane active">
						<div class="row">
							<div class="col-lg-12 mt-3">
								<!-- <form class="" action="valores/resumen" method="post"> -->

                <?php
                  foreach ($valCount as $key => $val) { ?>
                    <div id="accordion_<?= $key ?>">
                      <div class="card">
                        <div class="card-header val_ch" id="heading_<?= $key ?>">
                          <h5 class="mb-0">
                            <button class="btn btn-link val_btn" data-toggle="collapse" data-target="#collapse_<?= $key ?>" aria-expanded="true" aria-controls="collapse_<?= $key ?>">
                              <?= $val['valor']; ?>
                            </button>
                          </h5>
                        </div>

												<?php
												foreach ($valores as $key2 => $value) {

													if ($value['id_valor'] == $val['id_valor']) { ?>
														<div id="collapse_<?= $key ?>" class="collapse show tp" aria-labelledby="heading_<?= $key ?>" data-parent="#accordion_<?= $key ?>">
		                          <div class="card-body">

																	<div class="card">
																	  <div class="card-body cpc_cb">
																			<div class="row">
																				<div class="form-group col-lg-12">
																					<h5><?= $value['nombre'].' '.$value['apellido'] ?></h5>
																					<!-- <label class="form-control-label" name="clientes[]" rows="2"><?= $value['username'] ?></label> -->
																				</div>
																				<div class="form-group col-lg-4">

																					<label class="form-control-label"> <h6>Clientes</h6> </label><br>
																					<label class="form-control-label app" name="clientes[]" rows="2"><?= $value['clientes'] ?></label>
																				</div>

																				<div class="form-group col-lg-4">
																					<label class="form-control-label"> <h6>Proveedores</h6> </label><br>
																					<label class="form-control-label app" name="proveedores[]" rows="2"><?= $value['proveedores'] ?></label>
																					<!-- <input type="hidden" name="id[]" value="<?= $value['id'] ?>"> -->
																				</div>

																				<div class="form-group col-lg-4">
																					<label class="form-control-label"> <h6>Colaboradores</h6> </label><br>
																					<label class="form-control-label app" name="colaboradores[]" rows="2"><?= $value['colaboradores'] ?></label>
																				</div>
																			</div>
																	  </div>
																	</div>
																	<hr>
		                          </div>
		                        </div>
												<?php
												}
											}?>

                      </div>
                    </div>
                <?php  } ?>

									<div class="col-lg-12 text-right">
										<div class="btn-group float-sm-left">
											<a href="<?= Url::to(['valores/aplicar']) ?>" class="btn btn-primary waves-effect waves-light btnPrevious"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
										</div>

		                <div class="btn-group float-sm-right mr-1">
											<form action="sig-seccion" method="post">
												<button type="submit" class="btn btn-primary a_icon" name="sig-seccion-valores" <?= $bandera == true ? 'enabled' : 'disabled'?>>Siguiente sección <i class="icon-arrow-right-circle icons"></i></button>
											</form>
										</div>
									</div>
								<!-- </form> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
