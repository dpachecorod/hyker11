<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<div class="icheck-material-primary">
	<?php
	$tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
	if ($tipoUsuario == 1) { ?>
		<input type="checkbox" id="area_<?= $model->id ?>" class="check_area vieja_area" name="areas[]" value="<?= $model->id ?>"<?= $model->estaChecada() ? ' checked' : '' ?>/>
		<label for="area_<?= $model->id ?>"><?= $model->nombre ?></label>
	<?php } else { ?>
		<label for="area_<?= $model->id ?>"><i class="fa fa-check-circle"></i> <span><?= $model->nombre ?></span></label>
	<?php }?>

</div>
