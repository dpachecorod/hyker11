<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerCssFile('@web/css/site/login.css');

$this->title = 'Iniciar sesión';

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container h-100">
    <div class="d-flex justify-content-center h-100">
        <div class="user_card">
            <div class="d-flex justify-content-center">
                <div class="brand_logo_container">
                    <img src="<?= Url::to('@web/images/logo_cuadrado.png') ?>" class="brand_logo" alt="Logo">
                </div>
            </div>
            <div class="d-flex justify-content-center form_container">
                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
                    <div class="input-group mb-3">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="zmdi zmdi-account"></i></span>
                        </div>
                        
                        <?= $form->field($model, 'username', ['template' => '{input}', 'options' => ['tag' => false]])->textInput(['class' => 'fondo_gris form-control input_user'])->label(false); ?>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="zmdi zmdi-key"></i></span>
                        </div>
                        <?= $form->field($model, 'password', ['template' => '{input}', 'options' => ['tag' => false]])->passwordInput(['class' => 'fondo_gris form-control input_pass'])->label(false); ?>
                    </div>
                    <div class="d-flex justify-content-center mb-2 login_container">
                        <?= Html::submitButton('Ingresar', ['class' => 'btn login_btn', 'name' => 'login-button']) ?>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
            <div class="mt-4">
                <div class="d-flex justify-content-center links color_negro">
                    ¿No tienes una cuenta? <a href="#" class="ml-2 enlace_login">Regístrate</a>
                </div>
                <div class="d-flex justify-content-center links color_negro">
                    <a href="#" class="enlace_login">¿Olvidaste tu contraseña?</a>
                </div>
            </div>
        </div>
    </div>
</div>