<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<div class="icheck-material-primary">
	<?php
	$tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
	// print_r($tipoUsuario);
	// exit();
	if ($tipoUsuario == 1) { ?>
		<input type="checkbox" id="nueva_area_<?= $model->id ?>" class="check_area nueva_area" name="nuevas_areas[]" value="<?= $model->id ?>"<?= $model->eliminado == '0' ? ' checked' : '' ?>/>
		<label for="nueva_area_<?= $model->id ?>"><?= $model->descripcion ?></label>
	<?php } else { ?>
		<label for="nueva_area_<?= $model->id ?>"><i class="fa fa-check-circle"></i> <span><?= $model->descripcion ?></span></label>
	<?php }?>

</div>
