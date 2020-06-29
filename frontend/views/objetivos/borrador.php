<div class="row">
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_1->nombre ?>
            <div class="card-action">
            <i class="fa fa-handshake-o fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_1" class="mb-5">
          <?php foreach ($area_1->obtenerRespuestasNuevasSelec() as $respuesta) {
              $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
            ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                            <option value="1" <?= selected ?>>Socios clave</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                            <option value="0">Selecciona...</option>
                            <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                              $selected = '';
                              $id_seleccionado_perspectiva = '0';
                              if($respuesta_objetivo_canvas)
                                $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                              if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                                $selected = ' selected';
                            ?>
                            <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                            <?php } ?>
                          </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_2->nombre ?>
            <div class="card-action">
            <i class="fa fa-briefcase fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_2" class="mb-5">
          <?php foreach ($area_2->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                            <option value="2" <?= selected ?>>Actividades clave</option>
                         </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_3->nombre ?>
            <div class="card-action">
            <i class="fa fa-star fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_3" class="mb-5">
          <?php foreach ($area_3->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="3" <?= selected ?>>Recursos clave</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_4->nombre ?>
            <div class="card-action">
            <i class="fa fa-gift fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_4" class="mb-5">
          <?php foreach ($area_4->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="4" <?= selected ?>>Propuesta de valor</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_5->nombre ?>
            <div class="card-action">
            <i class="fa fa-heart fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_5" class="mb-5">
          <?php foreach ($area_5->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="5" <?= selected ?>>Relaciones con clientes</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_6->nombre ?>
            <div class="card-action">
            <i class="fa fa-truck fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_6" class="mb-5">
          <?php foreach ($area_6->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="6" <?= selected ?>>Canales</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_7->nombre ?>
            <div class="card-action">
            <i class="fa fa-users fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_7" class="mb-5">
          <?php foreach ($area_7->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="7" <?= selected ?>>Segmento de clientes</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_8->nombre ?>
            <div class="card-action">
            <i class="fa fa-file-text-o fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_8" class="mb-5">
          <?php foreach ($area_8->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="8" <?= selected ?>>Estructura de costos</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
    <div class="col-sm-6">
      <div class="card">
        <div class="card-header border_card_canvas pl-2 pr-2 pb-0">
          <div class="card-title fuente_titulo_canvas">
            <?= $area_9->nombre ?>
            <div class="card-action">
            <i class="fa fa-money fuente_icono_canvas"></i>
                  </div>
          </div>
      </div>
      <div class="card-body pt-0 p-2">
        <div id="body_9" class="mb-5">
          <?php foreach ($area_9->obtenerRespuestasNuevasSelec() as $respuesta) {
            $respuesta_objetivo_canvas = $respuesta->seleccionadaObjetivos();
          ?>
            <div class="icheck-material-primary">
              <input type="checkbox" id="canvas_<?= $respuesta->id ?>" class="check_canvas" name="canvas_futuro[]" value="<?= $respuesta->id ?>"<?= $respuesta_objetivo_canvas ? ' checked' : '' ?>/>
              <label for="canvas_<?= $respuesta->id ?>"><?= $respuesta->respuesta ?></label>
            </div>
            <div id="selects_<?= $respuesta->id ?>" class="collapse<?= $respuesta_objetivo_canvas ? ' show' : '' ?> row">
                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">Canvas</label>
                          <select class="form-control single-select" name="id_canvas[<?= $respuesta->id ?>]" <?= disabled ?>>
                             <option value="9" <?= selected ?>>Fuente de ingresos</option>
                          </select>
                        </div>

                        <div class="form-group col-sm-6 text-center">
                          <label class="col-form-label form-control-label">BSC</label>
                          <select class="form-control single-select" name="id_perspectiva[<?= $respuesta->id ?>]">
                  <option value="0">Selecciona...</option>
                  <?php foreach ($opciones_perspectivas as $opcion_perspectiva) {
                    $selected = '';
                    $id_seleccionado_perspectiva = '0';
                    if($respuesta_objetivo_canvas)
                      $id_seleccionado_perspectiva = $respuesta_objetivo_canvas->id_perspectiva;

                    if($opcion_perspectiva->id == $id_seleccionado_perspectiva)
                      $selected = ' selected';
                  ?>
                    <option value="<?= $opcion_perspectiva->id ?>"<?= $selected ?>><?= $opcion_perspectiva->nombre ?></option>
                  <?php } ?>
                </select>
                        </div>
                    </div>
          <?php } ?>
        </div>
      </div>
    </div>
    </div>
</div>



<?php
public function actionSeleccionarCanvas()
{
    $regresar = '0';
    if(isset($_POST['guardar'])){

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $regresar = $_POST['regresar'];

        //Eliminar los objetivos posteriores de todos los objetivos canvas individuales
        $respuestas_eliminar_temporal_canvas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
        foreach ($respuestas_eliminar_temporal_canvas as $respuesta_eliminar_temporal_canvas) {
            RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_canvas->id.' AND eliminado = 0');
            /*$respuesta_objetivo_canvas = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_canvas->id.' AND eliminado = 0')->one();
            if($respuesta_objetivo_canvas){
                $respuesta_objetivo_canvas->eliminado = 1;
                $respuesta_objetivo_canvas->save(false);
            }*/
        }

        //Eliminar todos los objetivos canvas padres
        RespuestasObjetivosCanvas::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND eliminado = 0');
        if(isset($_POST['canvas_futuro'])){
            foreach ($_POST['canvas_futuro'] as $id_respuesta_canvas) {
                $respuesta_canvas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_canvas_futuro = '.$id_respuesta_canvas)->one();
                if($respuesta_canvas){
                    $respuesta_canvas->id_area_canvas = $_POST['id_canvas'][$posicion];
                    $respuesta_canvas->id_perspectiva = $_POST['id_perspectiva'][$posicion];
                    $respuesta_canvas->eliminado = 0;
                    $respuesta_canvas->save(false);

                    //Reagregamos a la nueva tabla
                    //Dui
                    RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_canvas->id.' AND eliminado = 1');
                    /*$respuesta_objetivo_canvas = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_canvas->id.' AND eliminado = 1')->one();
                    $respuesta_objetivo_canvas->eliminado = 0;
                    $respuesta_objetivo_canvas->save(false);*/
                }else{
                    $respuesta_canvas = new RespuestasObjetivosCanvas();
                    $respuesta_canvas->id_planeacion = $planeacion->id;
                    $respuesta_canvas->id_respuesta_canvas_futuro = $id_respuesta_canvas;
                    $respuesta_canvas->id_area_canvas = $_POST['id_canvas'][$id_respuesta_canvas];
                    $respuesta_canvas->id_perspectiva = $_POST['id_perspectiva'][$id_respuesta_canvas];
                    $respuesta_canvas->eliminado = 0;
                    $respuesta_canvas->save(false);

                    //Agregamos a la nueva tabla
                    //Dui
                    /*$respuesta_objetivo_canvas = new RespuestasObjetivos();
                    $respuesta_objetivo_canvas->id_planeacion = $planeacion->id;
                    $respuesta_objetivo_canvas->tipo_procedencia = 1;
                    $respuesta_objetivo_canvas->id_respuesta_procedencia = $respuesta_canvas->id;
                    $respuesta_objetivo_canvas->id_area_canvas = $_POST['id_canvas'][$id_respuesta_canvas];
                    $respuesta_objetivo_canvas->id_perspectiva = $_POST['id_perspectiva'][$id_respuesta_canvas];
                    $respuesta_objetivo_canvas->eliminado = 0;
                    $respuesta_objetivo_canvas->save(false);*/
                }
            }
        }

        //Se debe eliminar los objetivos nacientes de fusiones de objetivos posteriores a eliminar
        $respuestas_revisar_temporal_canvas_completo = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 1')->all();
        foreach ($respuestas_revisar_temporal_canvas_completo as $respuesta_revisar_temporal_canvas_completo) {
            $respuestas_objetivos_eliminar = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_revisar_temporal_canvas_completo->id)->all();
            foreach ($respuestas_objetivos_eliminar as $respuesta_objetivo_eliminar) {
                if($respuesta_objetivo_eliminar){
                    $respuesta_objetivo_eliminar->seleccionado = 0;
                    $respuesta_objetivo_eliminar->eliminado = 1;
                    $respuesta_objetivo_eliminar->save(false);

                    if($respuesta_objetivo_eliminar->id_par != 0){
                        $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id.' AND eliminado = 0')->one();
                        if(!$respuesta_hija_temporal_objetivo){
                            $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id_par.' AND eliminado = 0')->one();
                            if($respuesta_hija_temporal_objetivo){
                                $respuesta_hija_temporal_objetivo->id_padre = 0;
                                $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                $respuesta_hija_temporal_objetivo->eliminado = 1;
                                $respuesta_hija_temporal_objetivo->save(false);
                            }
                        }else{
                            $respuesta_hija_temporal_objetivo->id_padre = 0;
                            $respuesta_hija_temporal_objetivo->seleccionado = 0;
                            $respuesta_hija_temporal_objetivo->eliminado = 1;
                            $respuesta_hija_temporal_objetivo->save(false);
                        }
                    }

                    //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                    $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_eliminar->id_par);
                    if($respuesta_par_temporal){
                        $respuesta_par_temporal->id_par = 0;
                        $respuesta_par_temporal->save(false);
                    }
                    $respuesta_objetivo_eliminar->id_par = 0;
                    $respuesta_objetivo_eliminar->save(false);
                }
            }
        }
    }
    return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
}
?>
