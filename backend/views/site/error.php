<?php

  /* @var $this yii\web\View */
  use yii\helpers\Html;
  use yii\helpers\Url;

  $this->registerCssFile("@web/css/site/error.css");
  ?>
  <div class="container">

    <!-- Error content -->
    <div class="row">
      <div class="col-md-6 offset-md-3">
        <div class="row">
          <div class="col-md-6 right-divider">
            <? if ($flag === 0) { ?>
              <h3 class="error-title"><?=$statusCode?></h3>
            <? }else{ ?>
              <h3 class="error-title2">Se ha producido un error.</h3>
            <? } ?>
          </div>
          <div class="col-md-6 ct-btn">
            <? if ($flag === 0) { ?>
              <h3>Se ha producido un error. <br> <?=$message?></h3>
            <? }else{ ?>
              <!-- Button trigger modal -->
              <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modalDetails">
                Detalles
              </button>
            <? } ?>
          </div>
        </div>
      </div>

      <div class="col-lg-3 ">

      </div>
      <div class="col-lg-3">

      </div>
      <div class="col-lg-6 error-divider">
        <br>
        <h4>Los siguientes links podrían ser de utilidad:</h4>
        <div class="list-group">
          <a href="<?=Url::to(['site/index']); ?>" class="list-group-item">
            <i class="fa fa-home"></i> <span>Pagina principal</span>
          </a>
          <a href="/admin/clientes/index" class="list-group-item">
            <i class="zmdi zmdi-accounts"></i> <span>Clientes</span>
          </a>
          <a href="/admin/site/perfil" class="list-group-item"><i class="fa fa-user"></i> <span>Perfil</span> </a>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header m-h">
          <h4 class="modal-title h3-title" id="exampleModalLabel">¡Contactar al administrador!</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-2 ct-i">
              <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            </div>
            <div class="col-md-10 ct-p">
              <p class="e-msj"><?=$message?></p>
            </div>
          </div>
        </div>
        <div class="modal-footer m-f">
          <button type="button" class="btn btn-warning btn-s" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
