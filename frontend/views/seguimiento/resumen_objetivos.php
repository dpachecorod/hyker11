<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/seguimiento/resumen_objetivos.css');

$this->registerJsFile('@web/plantilla_2/plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile('@web/js/seguimiento/resumen_objetivos.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Objetivos estratégicos';
//
// $this->params['breadcrumbs'][] = 'Objetivos';
// $this->params['breadcrumbs'][] = 'Resúmen';
//
// $this->params['ruta_breadcrumbs'][] = 'seguimiento/calendario';
// $this->params['ruta_breadcrumbs'][] = '';

$tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
$id_usuario = \Yii::$app->user->getIdentity()->id;
?>

<div class="row mt-3 main_row">
    <div class="col-12 col-lg-6 col-xl-4">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div id="grafica_grave" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_grave * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos graves</h6>
                        <small class="mb-0"><b><?= $meses_grave ?></b> <?= $meses_grave == '1' ? 'mes' : 'meses' ?> con clasificación grave</small>
                    </div>
                    <i class="zmdi zmdi-thumb-down text-danger fa-2x"></i>
                </div>
            </div>
        </div>
     </div>
     <div class="col-12 col-lg-6 col-xl-4">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div id="grafica_normal" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_normal * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos regulares</h6>
                        <small class="mb-0"><b><?= $meses_normal ?></b> <?= $meses_normal == '1' ? 'mes' : 'meses' ?> con clasificación normal</small>
                    </div>
                    <i class="zmdi zmdi-thumb-up-down text-warning fa-2x"></i>
                </div>
            </div>
        </div>
     </div>
     <div class="col-12 col-lg-12 col-xl-4">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div id="grafica_excelente" class="w_chart" data-percent="<?= $total_meses_posibles <= 0 ? number_format(0, 2, '.', '') : number_format(round((($meses_excelente * 100) / $total_meses_posibles), 2), 2, '.', '') ?>">
                        <span class="w_percent"></span>
                    </div>
                    <div class="media-body ml-3">
                        <h6 class="mb-0">Objetivos excelentes</h6>
                        <small class="mb-0"><b><?= $meses_excelente ?></b> <?= $meses_excelente == '1' ? 'mes' : 'meses' ?> con clasificación excelente</small>
                    </div>
                    <i class="zmdi zmdi-thumb-up text-success fa-2x"></i>
                </div>
            </div>
        </div>
     </div>
</div><!--End Row-->

<div class="card mb-0">
    <div class="card-header">
        <div class="card-title row mb-0">
            <div class="col-md-9">Detalle por usuario</div>
            <div class="col-md-3">
                <select class="form-control" id="select_usuarios">
                    <?php if ($tipo_usuario == 1) {?>
                            <option value="0">Resumen general</option>
                    <?php }foreach ($usuarios as $usuario) {
                              if ($tipo_usuario == 1) { ?>
                                <option value="<?= $usuario->id ?>"><?= $usuario->nombre.' '.$usuario->apellido ?></option>
                      <?php  } else {
                                if ($id_usuario == $usuario->id) { ?>
                                  <option value="<?= $usuario->id ?>"><?= $usuario->nombre.' '.$usuario->apellido ?></option>
                        <?php   }
                            }
                          } ?>
                </select>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive borde_marcado">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th scope="col" class="col_30">Objetivo</th>
                <th scope="col" class="col_25">Indicador</th>
                <th scope="col" class="col_25">Responsable</th>
                <th scope="col" class="col_15">Objetivos graves</th>
                <th scope="col" class="col_15">Objetivos normales</th>
                <th scope="col" class="col_15">Objetivos excelentes</th>
            </tr>
        </thead>
        <tbody id="contenedor_resumen"></tbody>
    </table>
</div>

<div class="row mt-4">
	<div class="col-md-12 text-right">
		<a href="<?= Url::to(['seguimiento/calendario']) ?>" class="btn btn-primary waves-effect waves-light m-1"><i class="fa fa-arrow-left mr-1"></i> Regresar</a>
	</div>
</div>
