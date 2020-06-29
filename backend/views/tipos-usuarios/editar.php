<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

use yii\bootstrap\ActiveForm;

use common\models\Funciones;

$this->registerJsFile('@web/js/tipos-usuarios/editar.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile('@web/css/tipos-usuarios/editar.css');

$this->title = 'Editar';

$this->params['breadcrumbs'][] = 'Tipos de usuarios';
$this->params['breadcrumbs'][] = $this->title;

$this->params['ruta_breadcrumbs'][] = 'tipos-usuarios/index';
$this->params['ruta_breadcrumbs'][] = '';
?>

<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['enableClientScript' => false]); ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="col-form-label form-control-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= $tipo->nombre ?>">
                        <textarea id="funcionesH" name="name" rows="8" cols="80" style="display:none;"><?= $json ?></textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php
                    $contador_funciones = 0;
                    $bandera_segunda_parte = 0;
                    $bandera_col = 0;
                    foreach ($funciones as $funcion) {

                      if ($bandera_col <= 2) ?>
                        <div class="col-md-4">

                          <div class="accordion" id="accordionExample<?= $funcion->id ?>">
                            <div class="card">
                              <div class="card-header" id="headingOne<?= $funcion->id ?>">
                                <h2 class="mb-0">
                                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne<?= $funcion->id ?>" aria-expanded="true" aria-controls="collapseOne">
                                    <?= $funcion->nombre ?>
                                  </button>
                                </h2>
                              </div>

                              <div id="collapseOne<?= $funcion->id ?>" class="collapse show tp" aria-labelledby="headingOne" data-parent="#accordionExample<?= $funcion->id ?>">
                                <div class="card-body">
                                  <div class="form-group pt-15">
                                      <div class="">
                                        <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion->id ?>" value="<?= $funcion->id ?>" <?= $funcion->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                        <label for="funcion_<?= $funcion->id ?>"><?= $funcion->nombre ?></label>
                                      </div>
                                <?php
                                  $contador_funciones++;
                                  $funciones_hijas = Funciones::find()->where('id_padre = '.$funcion->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
                                  foreach ($funciones_hijas as $funcion_hija) { ?>
                                      <div class=" ml-2">
                                          <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion_hija->id ?>" value="<?= $funcion_hija->id ?>" <?= $funcion_hija->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                          <label for="funcion_<?= $funcion_hija->id ?>"><?= $funcion_hija->nombre ?></label>
                                      </div>
                                      <?php
                                              $contador_funciones++;
                                              $funciones_hijas2 = Funciones::find()->where('id_padre = '.$funcion_hija->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

                                              foreach ($funciones_hijas2 as $funcion_hija2) { ?>
                                                  <div class=" ml-3">
                                                      <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion_hija2->id ?>" value="<?= $funcion_hija2->id ?>" <?= $funcion_hija2->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                                      <label for="funcion_<?= $funcion_hija2->id ?>"><?= $funcion_hija2->nombre ?></label>
                                                  </div>

                                                  <?php
                                                          $contador_funciones++;
                                                          $funciones_hijas3 = Funciones::find()->where('id_padre = '.$funcion_hija2->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

                                                          foreach ($funciones_hijas3 as $funcion_hija3) { ?>
                                                              <div class=" ml-4">
                                                                <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion_hija3->id ?>" value="<?= $funcion_hija3->id ?>" <?= $funcion_hija3->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                                                <label for="funcion_<?= $funcion_hija3->id ?>"><?= $funcion_hija3->nombre ?></label>
                                                              </div>

                                                              <?php
                                                              $contador_funciones++;
                                                              $funciones_hijas4 = Funciones::find()->where('id_padre = '.$funcion_hija3->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

                                                              foreach ($funciones_hijas4 as $funcion_hija4) { ?>
                                                                  <div class=" ml-5">
                                                                    <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion_hija4->id ?>" value="<?= $funcion_hija4->id ?>" <?= $funcion_hija4->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                                                    <label for="funcion_<?= $funcion_hija4->id ?>"><?= $funcion_hija4->nombre ?></label>
                                                                  </div>

                                                                  <?php
                                                                  $contador_funciones++;
                                                                  $funciones_hijas5 = Funciones::find()->where('id_padre = '.$funcion_hija4->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

                                                                  foreach ($funciones_hijas5 as $funcion_hija5) { ?>
                                                                      <div class=" ml-5">
                                                                        <input type="checkbox" name="funciones[]" id="funcion_<?= $funcion_hija5->id ?>" value="<?= $funcion_hija5->id ?>" <?= $funcion_hija5->agregadoPermisos($tipo->id) ? ' checked' : '' ?>/>
                                                                        <label for="funcion_<?= $funcion_hija5->id ?>"><?= $funcion_hija5->nombre ?></label>
                                                                      </div>
                                                                <?php
                                                                 }
                                                           }
                                                      }
                                              }
                                  }
                                  ?>
                                  <!-- Div form-group -->
                                  </div>
                                  <!-- Div card body   -->
                                </div>
                                <!-- Div Collapse -->
                              </div>
                              <!-- Div Card  -->
                            </div>
                            <!-- Div acordeón -->
                          </div>
                          <!-- Div Columna -->
                        </div>

            <?php       $bandera_col++;
                  } //END FOREACH ?>


        <!-- END DIV ROW -->
            </div>

            <div class="form-group row">
                <div class="col-lg-12 text-right">
                    <button type="submit" class="btn btn-success" name="guardar">Guardar</button>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
