<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre.' '.$model->apellido ?></th>
<th><?= $model->obtenerTipoCliente()->nombre ?></th>
<th><?= $model->email ?></th>
<td>
	<?php if(isset($session['permisos'][13]) || isset($session['permisos'][14])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][13])){ ?>
					<a href="<?= Url::to(['usuarios-clientes/editar', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][14])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre.' '.$model->apellido ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
