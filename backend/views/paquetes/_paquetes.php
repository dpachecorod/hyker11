<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre ?></th>
<th><?= $model->precio ?></th>
<th><?= $model->max_users ?></th>
<th><?= $model->trial_time ?></th>

<td>
	<?php if(isset($session['permisos'][149])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<a href="<?= Url::to(['paquetes/editar', 'id' => $model->id_paquete]) ?>" data-accion="editar" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id_paquete ?>', '<?= $model->nombre ?>');" data-accion="eliminar" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
			</div>
		</div>
	<?php } ?>
</td>
