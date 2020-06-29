<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td class="white_space_unset"><?= $model->nombre ?></td>
<td class="white_space_unset"><small class="badge badge-warning" style="background-color: rgb(<?= $model->color ?>);">rgb(<?= $model->color ?>)</small></td>
<td class="white_space_unset"><i class="fa <?= $model->icono ?>"></i></td>
<td class="white_space_unset">
	<?php if(isset($session['permisos'][52])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][52])){ ?>
					<a href="javascript:void(0)" onclick="prepararEditarArea('<?= $model->id ?>', '<?= $model->nombre ?>');" data-accion="guardar-area" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
