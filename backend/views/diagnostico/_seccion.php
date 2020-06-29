<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->orden ?></th>
<th><?= $model->nombre ?></th>
<th><?= $model->obtenerTotalPreguntas() ?></th>
<td>
	<?php if(isset($session['permisos'][25]) || isset($session['permisos'][26]) || isset($session['permisos'][30])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][25])){ ?>
					<a href="<?= Url::to(['diagnostico/editar-seccion', 'id' => $model->id]) ?>" data-accion="editar-seccion" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][26])){ ?>
					<a href="<?= Url::to(['diagnostico/preguntas-seccion', 'id' => $model->id]) ?>" data-accion="preguntas-seccion" class="dropdowna-item"> <i class="fa fa-pencil-square-o"></i> <span>Preguntas</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][30])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->nombre ?>');" data-accion="eliminar-seccion" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
