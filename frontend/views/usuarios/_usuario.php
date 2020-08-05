<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre.' '.$model->apellido ?></th>
<th><?= $model->obtenerTipoCliente()->nombre ?></th>
<th><?= $model->email ?></th>
<th><?= $model->obtenerFechaRegistro() ?></th>
<td>
	<?php if($session['tipo'] == '1'){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<a href="<?= Url::to(['usuarios/editar', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre.' '.$model->apellido ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
			</div>
			<!-- <div class="dropdown-menu">
				<a href="<?= Url::to(['usuarios/editar', 'id' => $model->id]) ?>" class="dropdown-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre.' '.$model->apellido ?>');" class="dropdown-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
			</div> -->
		</div>
	<?php } ?>
</td>
