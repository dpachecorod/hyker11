<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use yii\widgets\ListView;

$session = Yii::$app->session;

$this->registerJsFile('@web/js/pagina/inicio.js', ['depends' => [\yii\web\JqueryAsset::className()]]);

$widgetSlides = ListView::begin([
    'dataProvider' => $slidesDataProvider,
    'options' => [
        'tag' => 'tbody',
    ],
    'itemView' => '_slider_inicio',
    'itemOptions' => [
        'tag' => 'tr',
    ],
    'summary' => 'Imágen inicial {begin} A {end} DE {totalCount}',
    'layout' => '{items}',
]);

$this->title = 'Inicio';

$this->params['breadcrumbs'][] = 'Página web';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'pagina/inicio';
$this->params['ruta_breadcrumbs'][] = '';

?>

<div class="card">
	<div class="card-body">
		<?php $form = ActiveForm::begin(['enableClientScript' => false, 'options' => ['enctype' => 'multipart/form-data']]); ?>
			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label"><i class="fa fa-sticky-note-o"></i> <span>Nombre de la sección</span></label>
					<input type="text" class="form-control" id="nombre_seccion" name="nombre_seccion" value="<?= $web_hiker->nombre ?>">
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label"><i class="fa fa-sticky-note"></i> <span>Título de la sección</span></label>
					<input type="text" class="form-control" id="titulo_seccion" name="titulo_seccion" value="<?= $web_hiker->titulo ?>">
				</div>
			</div>

			<div class="row">
				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label"><i class="fa fa-send-o"></i> <span>Logo claro</span></label>
					<div class="input-group mb-3">
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="logo_claro" name="logo_claro">
							<label class="custom-file-label" for="logo_claro">Cargar imágen</label>
						</div>
					</div>
				</div>

				<div class="form-group col-lg-6">
					<label class="col-form-label form-control-label"><i class="fa fa-send"></i> <span>Logo oscuro</span></label>
					<div class="input-group mb-3">
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="logo_oscuro" name="logo_oscuro">
							<label class="custom-file-label" for="logo_oscuro">Cargar imágen</label>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-6">
					<img id="img_preview_foto" src="<?= file_exists($imagenes_logo->getPathLogo('claro')) ? $imagenes_logo->getUrlLogo('claro').'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-toggle="modal" data-bigimage="<?= file_exists($imagenes_logo->getPathLogo('claro')) ? $imagenes_logo->getUrlLogo('claro').'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-target="#myModalClaro" alt="profile-image" class="profile img_logo_claro">
				</div>

				<div class="col-lg-6">
					<img id="img_preview_foto" src="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-toggle="modal" data-bigimage="<?= file_exists($imagenes_logo->getPathLogo('oscuro')) ? $imagenes_logo->getUrlLogo('oscuro').'?t='.time() : 'https://via.placeholder.com/110x110' ?>" data-target="#myModalOscuro" alt="profile-image" class="profile img_logo_oscuro">
				</div>
			</div>

			<div class="row">
				<div class="form-group text-right col-lg-12">
          <?php if(isset($session['permisos'][135])){ ?>
						      <button type="submit" class="btn btn-success" name="guardar"><i class="fa fa-check-square-o"></i>Guardar</button>
					<?php } ?>

				</div>
			</div>
		<?php ActiveForm::end(); ?>
  	</div>
</div>
<div class="row">
	<div class="col-lg-12 text-right mb-3">
		<div class="btn-group float-sm-right">
			<a href="<?= Url::to(['pagina/nuevo-inicio-slide']) ?>" data-accion="nuevo-inicio-slide" class="btn btn-success waves-effect waves-light"><i class="fa fa-plus mr-1"></i> Nuevo slide</a>
		</div>
	</div>
</div>

<div class="card">
	<div class="table-responsive">
    <table class="table table-hover">
  		<thead>
  			<tr>
  				<th scope="col" class="white_space_unset"><i class="fa fa-list-ol"></i> <span>Orden</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-picture-o"></i> <span>Imágen</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-book"></i> <span>Título</span></th>
  				<th scope="col" class="white_space_unset"><i class="fa fa-sliders"></i> <span>Tipo de slide</span></th>
  				<th scope="col" class="white_space_unset"></th>
  			</tr>
  		</thead>
  		<tbody>
  			<?= $widgetSlides->renderItems(); ?>
  		</tbody>
  	</table>
  </div>
</div>

<!--Eliminar Modal -->
<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Eliminar slide</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de eliminar el slide <b id="contenedor_slide"></b>?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
				<a id="btn_eliminar" href="<?= Url::to(['pagina/eliminar-inicio-slide', 'id' => 0]) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> Eliminar</a>
			</div>
		</div>
	</div>
</div>
<!--Eliminar Modal -->

<!-- Modal -->
<div class="modal fade" id="myModalClaro" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<img src="//media.tenor.com/images/556e9ff845b7dd0c62dcdbbb00babb4b/tenor.gif" alt="" id="image_claro" class="img-fluid">
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="myModalOscuro" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<img src="//media.tenor.com/images/556e9ff845b7dd0c62dcdbbb00babb4b/tenor.gif" alt="" id="image_oscuro" class="img-fluid">
			</div>
		</div>
	</div>
</div>
