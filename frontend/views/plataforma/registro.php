<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
use yii\helpers\Url;
use frontend\assets\LoginAsset;
use frontend\models\SignupForm;
use common\models\SlidesInicio;
use yii\bootstrap\ActiveForm;
use yii\widgets\Breadcrumbs;

$imagenes_logo = new SlidesInicio();
LoginAsset::register($this);

if(!isset($model)){
  $model = new SignupForm();
}

?>
<?php $this->beginPage();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <?=Html::csrfMetaTags()?>
    <title><?=Html::encode($this->title)?></title>
    <?php $this->head()?>
</head>
<body>
  <?php $this->beginBody();?>



    <!-- <div class="wrapper fadeInDown">
      <div id="formContent">
        <div class="fadeIn first">
        <img id="logo_headbar" src="<?=$imagenes_logo->getUrlLogo('oscuro')?>" alt="LOGO">
        </div>
          <?php $form = ActiveForm::begin(['action' => ['plataforma/auth'], 'id' => 'login-form', 'enableClientScript' => false]);?>
          <?=$form->field($model, 'username')->textInput(['autofocus' => true, 'class' => "fadeIn first", 'placeholder' => "usuario"])?>
          <?=$form->field($model, 'password')->passwordInput(['class' => "fadeIn third", 'placeholder' => "contrasena"])?>
          <div class="form-group">
            <?=Html::submitButton('Ingresar', ["class" => "btn btn-primary"])?>
          </div>
        <?php ActiveForm::end();?>
        <div id="formFooter">
          <a class="underlineHover" href="registro">Crear una cuenta</a>
          <a class="underlineHover" href="#">¿Has olvidado tu contrasena?</a>
        </div>
      </div>
    </div> -->

    
    <div class="container h-100">
      <div class="d-flex justify-content-center h-100">
          <div class="user_card">
              <div class="d-flex justify-content-center">
                  <div class="brand_logo_container">
                      <img src="<?=Url::to('@web/images/logo_cuadrado.png')?>" class="brand_logo" alt="Logo">
                  </div>
      
              </div>
              <div></div>
              <div class="d-flex justify-content-center form_container">
                  <?php $form = ActiveForm::begin(['action' => ['plataforma/signup'], 'id' => 'login-form']);?>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'empresa')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Empresa"])->label(false);?>
                      </div>
                      <?php $sectores = [1=>"industria", 2=>"comercio", 3=>"servicios", 4=>"tecnologia"]?>
                      <div class="input-group mb-3">
                        <?=$form->field($model, 'sector')->dropDownList($sectores, ['class' => 'fondo_gris form-control input_user','prompt' => 'Sector empresa' ])->label(false);?>
                      </div>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'trabajadores')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Trbajadores"])->label(false);?>
                      </div>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'nombre')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Nombre"])->label(false);?>
                      </div>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'apellido')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Apellido"])->label(false);?>
                      </div>

                      <div class="input-group mb-3">
                          <?=$form->field($model, 'email')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Correo Electronico"])->label(false);?>
                      </div>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'username')->textInput(['class' => 'fondo_gris form-control input_user','placeholder'=>"Usuario"])->label(false);?>
                      </div>
                      <div class="input-group mb-3">
                          <?=$form->field($model, 'password')->passwordInput(['class' => 'fondo_gris form-control input_pass','placeholder'=>"Contrasena"])->label(false);?>
                      </div>
                      <div class="d-flex justify-content-center mb-2 login_container">
                          <?=Html::submitButton('Crear Cuenta', ['class' => 'btn login_btn', 'name' => 'login-button'])?>
                      </div>
                  <?php ActiveForm::end();?>
              </div>
          </div>
      </div>
  </div>
  <?php $this->endBody();?>
</body>
<?php $this->endPage();?>


