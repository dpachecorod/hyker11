<?php

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$this->registerCssFile('@web/css/seguimiento/resumen_seguimiento.css');

$this->registerJsFile('@web/js/seguimiento/resumen_seguimiento.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

// $this->title = 'Objetivos estratégicos';
//
// $this->params['breadcrumbs'][] = 'Iniciativas';
// $this->params['breadcrumbs'][] = 'Resúmen';
//
// $this->params['ruta_breadcrumbs'][] = 'seguimiento/calendario';
// $this->params['ruta_breadcrumbs'][] = '';

?>

<div class="row mt-3 main_row">
    <div class="col-12 col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-users text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= count($usuarios) ?></h4>
                        <p class="mb-0 ml-3 extra-small-font">Número de usuarios</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-list text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $total_iniciativas ?></h4>
                        <p class="mb-0 ml-3 extra-small-font">Total de iniciativas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-check-square-o text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $cumplimiento_global ?> %</h4>
                        <p class="mb-0 ml-3 extra-small-font">Cumplimiento (iniciativas)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="media align-items-center">
                    <div class="w-icon"><i class="fa fa-calendar text-warning"></i></div>
                    <div class="media-body ml-3 border-left-xs">
                        <h4 class="mb-0 ml-3"><?= $tiempo_transcurrido ?> %</h4>
                        <p class="mb-0 ml-3 extra-small-font">Tiempo transcurrido</p>
                    </div>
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
                    <option value="0">Resumen general</option>
                    <?php foreach ($usuarios as $usuario) { ?>
                        <option value="<?= $usuario->id ?>"><?= $usuario->nombre.' '.$usuario->apellido ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive borde_marcado">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th scope="col" class="col_15">Objetivo</th>
                <th scope="col" class="col_40">Iniciativa</th>
                <th scope="col" class="col_15">Resultados</th>
                <th scope="col" class="col_20">Avance</th>
                <th scope="col" class="col_10">%</th>
            </tr>
        </thead>
        <tbody id="contenedor_resumen"></tbody>
    </table>
</div>
