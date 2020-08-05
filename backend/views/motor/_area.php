<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->nombre ?></th>
<th><?= $model->obtenerTotalIndicadores() ?></th>
<td>
	<?php if(isset($session['permisos'][87]) || isset($session['permisos'][91]) || isset($session['permisos'][92])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][87])){ ?>
					<a href="<?= Url::to(['motor/indicadores', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil-square-o"></i> <span>Indicadores</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][91])){ ?>
					<a href="<?= Url::to(['motor/editar', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][92])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
