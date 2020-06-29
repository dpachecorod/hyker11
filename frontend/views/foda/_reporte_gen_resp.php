<?php

use yii\helpers\Url;

$session = Yii::$app->session;


?>

<div class="col-sm-8 contenido_campos"><?= $model->contenido ?></div>
<div class="col-sm-2 contenido_campos"><?= $model->obtenerCanvas() ? $model->obtenerCanvas()->nombre : '-' ?></div>
<div class="col-sm-2 contenido_campos"><?= $model->obtenerPerspectiva() ? $model->obtenerPerspectiva()->nombre : '-' ?></div>
