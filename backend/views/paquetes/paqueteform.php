<?php

/* @var $this yii\web\View */


use yii\helpers\Url;

use yii\bootstrap\ActiveForm;
use common\models\Permisos;

use yii\widgets\ListView;

$this->title = 'Nuevo';

$this->params['breadcrumbs'][] = 'Paquetes';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'paquetes/index';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['action' => ['paquetes/guardar'],'enableClientScript' => false]); ?>
			<div class="row">
			<?php if(isset($paquete)) { ?>
				<input class="form-control" type="text" name="id" value="<?php echo $paquete->id_paquete; ?>" hidden>
			<?php } ?> 
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Nombre</label>
					<input class="form-control" type="text" name="nombre" value="<?php echo isset($paquete) ? $paquete->nombre : "" ?>" required>
				</div>

				<div class="form-group col-lg-6">
					<label class="form-control-label">Precio Mensual</label>
                    <input id="input_precio" class="form-control" type="number" name="precio" value="<?php echo isset($paquete) ? $paquete->precio : "" ?>" required <?php if(isset($paquete)) { echo "disabled";} ?>>
				</div>
			</div>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Numero de Usuarios</label>
					<input id="input_ingresos" class="form-control" type="number" name="max_users" value="<?php echo  isset($paquete) ? $paquete->max_users : "" ?>" required>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label">Prueba Gratis</label>
					<input class="form-control" type="number" name="trial_time" value="<?php echo isset($paquete) ? $paquete->trial_time : "" ?>" required>
				</div>
			</div>
			<div class="form-group row">
				<div class="col-lg-12 text-right">
					<button type="submit" class="btn btn-success" name="guardar">Guardar</button>
				</div>
			</div>
		<?php ActiveForm::end(); ?>
	</div>
</div>



