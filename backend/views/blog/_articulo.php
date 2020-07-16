<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<td class="white_space_unset"><?= $model->titulo ?></td>
<td class="white_space_unset"><?= $model->obtenerFecha() ?></td>
<td class="white_space_unset">
	<?php if(isset($session['permisos'][34]) || isset($session['permisos'][35]) || isset($session['permisos'][39])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][34])){ ?>
					<a href="<?= Url::to(['blog/editar', 'id' => $model->id]) ?>" data-accion="editar" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][39])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->titulo ?>');" data-accion="eliminar" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
