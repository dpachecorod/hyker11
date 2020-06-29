<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td class="white_space_unset"><small class="badge float-right badge-<?= $model->tipo == '1' ? 'warning' : 'success' ?>"><?= $model->tipo == '1' ? 'A' : 'O' ?></small></td>
<td class="white_space_unset"><?= $model->obtenerSeccion()->nombre ?></td>
<td class="white_space_unset"><?= $model->respuesta ?></td>
<td class="white_space_unset"><?= $model->obtenerCanvas()->nombre ?></td>
<td class="white_space_unset"><?= $model->obtenerPerspectiva()->nombre ?></td>
<td class="white_space_unset"><?= $model->probabilidad ?></td>
<td class="white_space_unset"><?= $model->impacto ?></td>
<td class="white_space_unset"><?= $model->probabilidad * $model->impacto ?></td>
<td class="white_space_unset">
	<div class="btn-group" role="group">
		<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa fa-cogs"></i>
		</button>
		<div class="dropdown-menu">
			<a href="javascript:void(0)" onclick="prepararEditar('<?= $model->id ?>', '<?= $model->obtenerSeccion()->nombre ?>', '5');" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
			<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->id ?>', '<?= $model->obtenerSeccion()->nombre ?>', '5');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
		</div>
	</div>
</td>
