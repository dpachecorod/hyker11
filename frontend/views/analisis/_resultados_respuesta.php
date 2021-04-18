<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td class="white_space_unset"><small class="badge float-right badge-<?= $model->tipo == '1' ? 'warning' : 'success' ?>"><?= $model->tipo == '1' ? 'A' : 'O' ?></small></td>
<td class="white_space_unset"><?= $model->respuesta ?></td>
<td class="white_space_unset"><?= $model->obtenerCanvas()->nombre ?></td>
<td class="white_space_unset"><?= $model->obtenerPerspectiva()->nombre ?></td>
<td class="white_space_unset"><?= $model->probabilidad ?></td>
<td class="white_space_unset"><?= $model->impacto ?></td>
<td class="white_space_unset"><?= $model->probabilidad * $model->impacto ?></td>
<td class="white_space_unset">
  <div class="form-check">
    <input type="checkbox" class="form-check-input" id="checkbox_<?= $model->id ?>" name="cb[]" value="<?= $model->id ?>" <?= $model->seleccionada == '1' ? ' checked' : '' ?>>
  </div>
</td>
