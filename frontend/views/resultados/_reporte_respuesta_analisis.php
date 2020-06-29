<?php

use yii\helpers\Url;

$session = Yii::$app->session;
?>

<div class="row mx-0">
    <div class="col-sm-1">
        <small class="badge float-right badge-<?= $model->tipo == '1' ? 'warning' : 'success' ?> bg_reporte"><?= $model->tipo == '1' ? 'A' : 'O' ?></small>
    </div>
    <div class="col-sm-11 campo_respuesta"><?= $model->respuesta ?></div>
</div>
<div class="row mx-0">
    <div class="col-sm-3 cabezal_campos">
        Canvas
    </div>
    <div class="col-sm-2 cabezal_campos">
        BSC
    </div>
    <div class="col-sm-2 cabezal_campos">
        Probabilidad
    </div>
    <div class="col-sm-2 cabezal_campos">
        Impacto
    </div>
    <div class="col-sm-3 cabezal_campos">
        Índice de riesgo
    </div>
</div>

<div class="row mx-0">
    <div class="col-sm-3 contenido_campos"><?= $model->obtenerCanvas()->nombre ?></div>
    <div class="col-sm-2 contenido_campos"><?= $model->obtenerPerspectiva()->nombre ?></div>
    <div class="col-sm-2 contenido_campos"><?= $model->probabilidad ?></div>
    <div class="col-sm-2 contenido_campos"><?= $model->impacto ?></div>
    <div class="col-sm-3 contenido_campos"><?= $model->probabilidad * $model->impacto ?></div>
</div>
