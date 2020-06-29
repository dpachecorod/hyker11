<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre ?></th>
<th><?= $model->obtenerFechaRegistro() ?></th>
<td>
	<?php if(isset($session['permisos'][4]) || isset($session['permisos'][5]) || isset($session['permisos'][7])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][4])){ ?>
					<a href="<?= Url::to(['clientes/editar', 'id' => $model->id]) ?>" data-accion="editar" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][5])){ ?>
					<a href="<?= Url::to(['usuarios-clientes/index', 'id' => $model->id]) ?>" data-accion="index" class="dropdowna-item"> <i class="fa fa-id-card"></i> <span>Usuarios</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][7])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre ?>');" data-accion="eliminar" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
