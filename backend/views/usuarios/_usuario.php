<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre.' '.$model->apellido ?></th>
<th><?php if(isset($model->obtenerTipoUsuario()->nombre)) echo $model->obtenerTipoUsuario()->nombre; ?></th>
<th><?= $model->email ?></th>
<th><?= $model->obtenerFechaRegistro() ?></th>
<td>
	<?php if(isset($session['permisos'][11]) || isset($session['permisos'][12])){ ?>
		<div class="btn-group" role="group">
					<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-cogs"></i>
					</button>
					<div class="dropdown-menu" x-placement="top-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-57px, -50px, 0px);">
						<?php if(isset($session['permisos'][11])){ ?>
							<a href="<?= Url::to(['usuarios/editar', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
						<?php } ?>
						<?php if(isset($session['permisos'][12])){ ?>
							<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre.' '.$model->apellido ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
						<?php } ?>
					</div>
		</div>
	<?php } ?>
</td>
