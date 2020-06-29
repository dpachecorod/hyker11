<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<div class="col-md-6 col-sm-6 col-xs-12">
    <div class="service_item">
        <i class="<?= $model->icono ?>"></i>
        <a href="<?= Url::to(['site/servicio', 'id' => $model->id]) ?>"><h3><?= $model->nombre ?></h3></a>
        <p><?= $model->obtenerPreviaResumida(120) ?></p>
        <a href="<?= Url::to(['site/servicio', 'id' => $model->id]) ?>" class="ser_btn">Ver más <i class="fa fa-arrow-right"></i></a>
    </div>
</div>