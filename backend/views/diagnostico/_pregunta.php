<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->orden ?></th>
<th><?= $model->favorable ?></th>
<th><?= $model->desfavorable ?></th>
<td>
	<?php if(isset($session['permisos'][28]) || isset($session['permisos'][29])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][28])){ ?>
					<a href="<?= Url::to(['diagnostico/editar-pregunta', 'id' => $model->id]) ?>" data-accion="editar-pregunta" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][29])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminar('<?= $model->id ?>', '<?= $model->orden ?>');" data-accion="eliminar-pregunta" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
