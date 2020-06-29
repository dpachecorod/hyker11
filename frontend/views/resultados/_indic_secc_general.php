<?php

use yii\helpers\Url;

use common\models\PreguntasDiagnostico;

$session = Yii::$app->session;

?>
<div class="col-sm-12">
    <div class="media align-items-center pt-2">
        <div class="media-body text-left">
            <div class="progress-wrapper">
                <p><?= $model->nombre ?> <span class="float-right contenedor_seccion" id="contenedor_seccion_<?= $model->id ?>"><?= $model->obtenerPorcentajeGlobal() ?>%</span></p>
                <div class="progress" style="height: 5px;">
                    <div id="grafico_seccion_<?= $model->id ?>" class="progress-bar grafico_seccion" style="width:<?= $model->obtenerPorcentajeGlobal() ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
