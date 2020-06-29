<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->pregunta ?></th>
<td>
	<?php if(isset($session['permisos'][37]) || isset($session['permisos'][38])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][37])){ ?>
					<a href="<?= Url::to(['canvas/editar-pregunta', 'id' => $model->id]) ?>" data-accion="editar-pregunta" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][38])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->pregunta ?>');" data-accion="eliminar-pregunta" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
