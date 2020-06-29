<?php

use yii\helpers\Url;

use common\models\PreguntasDiagnostico;

$session = Yii::$app->session;

?>

<div class="col-sm-12">  
  <div class="media align-items-center pt-2">
    <div class="media-body text-left">

      <div class="progress-wrapper">
        <p><?= $model->nombre ?> <span class="float-right"><?= $model->obtenerPorcentaje($id_diagnostico) ?>%</span></p>
        <div class="progress" style="height: 5px;">
          <div class="progress-bar" style="width:<?= $model->obtenerPorcentaje($id_diagnostico) ?>%"></div>
        </div>
      </div>
    </div>
  </div>
</div>
