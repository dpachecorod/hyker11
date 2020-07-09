<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre ?></th>
<th><?= $model->obtenerNumeroAciertos() ?></th>
<th><?= $model->obtenerNumeroFaltas() ?></th>
<th><small class="badge badge-warning" style="background-color: <?= $model->color ?>;"><?= $model->color ?></small></th>
<td>
	<?php if(isset($session['permisos'][125]) || isset($session['permisos'][126])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][125])){ ?>
					<a href="<?= Url::to(['pagina/editar-paquete', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][126])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminarPaquete('<?= $model->id ?>', '<?= $model->nombre ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
