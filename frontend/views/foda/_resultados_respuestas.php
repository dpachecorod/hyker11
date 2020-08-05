<?php

use yii\helpers\Url;
use common\models\RespuestasFoda;

$session = Yii::$app->session;

$respuestasFoda = RespuestasFoda::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
?>

  <td class="white_space_unset resultados_r"><?= $model->contenido ?></td>
  <td class="white_space_unset">
    <div class="form-check">
      <input type="checkbox" class="form-check-input" id="checkbox_<?= $model->id ?>" name="cb[]" value="<?= $model->id ?>" <?= $model->seleccionada == '1' ? ' checked' : '' ?>>
    </div>
  </td>
