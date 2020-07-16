<?php

use yii\helpers\Url;

$session = Yii::$app->session;

?>

<th><?= $model->orden ?></th>
<th><img src="<?= file_exists($model->getPath()) ? $model->getUrl().'?t='.time() : 'https://via.placeholder.com/110x110' ?>" style="height: 60px;"></th>
<th><?= $model->titulo ?></th>
<th><?= $model->tipo_slide == '0' ? 'Imagen' : 'Video' ?></th>
<td>
	<?php if(isset($session['permisos'][112]) || isset($session['permisos'][113])){ ?>
		<div class="btn-group" role="group">
			<button type="button" class="btn btn-primary waves-effect waves-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fa fa-cogs"></i>
			</button>
			<div class="dropdown-menu">
				<?php if(isset($session['permisos'][112])){ ?>
					<a href="<?= Url::to(['pagina/editar-inicio-slide', 'id' => $model->id]) ?>" class="dropdowna-item"> <i class="fa fa-pencil"></i> <span>Editar</span> </a>
				<?php } ?>
				<?php if(isset($session['permisos'][113])){ ?>
					<a href="javascript:void(0)" onclick="prepararEliminarSlide('<?= $model->id ?>', '<?= $model->titulo ?>');" class="dropdowna-item"> <i class="fa fa-trash"></i> <span>Eliminar</span> </a>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</td>
