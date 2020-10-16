<?php
use yii\bootstrap\ActiveForm;
use frontend\models\AddCardForm;
use yii\helpers\Html;
if (!isset($model)) {
    $model = new AddCardForm();
}
 $this->title = 'Suscripción';
 
 if (!$isSuscriptionDetected ) {?>
<!-- No suscription detected -->

<P><?php if(isset($error))echo $error;?>
<div class="col-12 col-sm-12 col-md-12 col-lg-8 offset-lg-2">
    <p id="currentStepIndicator"></p>
    <div id="firstStepContainer" class="steps-container">
        <h4>Selecciona el plan ideal para tu organización</h4>
        <p>Cambia a un plan inferior o superior en cualquier momento.</p><br><br>
        <table class="table" style="border: none !important;">
            <thead>
                <tr style="border-top: hidden;">
                    <th scope="col" style="width:400px;"></th>
                    <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                        <?php $value = $paquetes[$i];?>  
                            <th scope="col" style="width:200px;" >
                                <button class="btn package-button-item package-button selectPackageBtn" id="<?php echo "btn-".$value->id_paquete?>"  selectedPrice="<?php echo $value->precio;?>" selectedMaxUsers="<?php echo $value->max_users;?>" selectedPackageId="<?php echo $value->id_paquete; ?>" selectedPackageName="<?php echo $value->nombre; ?>"><?php echo $value->nombre?></button>
                            </th>
                    <?php }?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">Precio</th>
                        <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                            <?php $value = $paquetes[$i];?>  
                                <td><p class='package-item package <?php echo "item-".$value->id_paquete?>'>$<?php echo $value->precio?>/mes</p></td>
                        <?php }?>
                </tr>
                <tr>
                    <th scope="row">Numero de usuarios</th>
                        <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                            <?php $value = $paquetes[$i];?>  
                                <td><p class='package-item package <?php echo "item-".$value->id_paquete?>'><?php echo $value->max_users?></p></td>
                        <?php }?>
                </tr>
                <tr>
                    <th scope="row">Prueba Gratis</th>
                        <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                            <?php $value = $paquetes[$i];?>  
                                <td><p class='package-item package <?php echo "item-".$value->id_paquete?>'><?php echo $value->trial_time?> dias</p></td>
                        <?php }?>
                </tr>
                <tr>
                    <th scope="row">Cancelacion Gratuita</th>
                        <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                            <?php $value = $paquetes[$i];?>  
                            <td> <p class='package-item package <?php echo "item-".$value->id_paquete?>'>Incluido</p></td>
                        <?php }?>
                </tr>
                <tr>
                    <th scope="row">Consultor Incluido</th>
                        <?php for ($i = 0; $i < count($paquetes); $i++) {?>
                            <?php $value = $paquetes[$i];?>  
                            <td><p class='package-item package <?php echo "item-".$value->id_paquete?>'>Incluido</p></td>
                        <?php }?>
                </tr>
            </tbody>
        </table>
        <br><br>
        <p style="font-size:small;">La disponibilidad del contenido en HD (720p), Full HD (1080p), Ultra HD (4K) y HDR depende de tu servicio de internet y del dispositivo en uso. No todo el contenido está disponible en HD, Full HD, Ultra HD o HDR. Consulta los Términos de uso para obtener más información.</p>
        <br>
        <button class="btn btn-next col-md-6 offset-md-3 continueBtn">Continuar</button>
    </div>
    <div id="secondStepContainer" class="steps-container">
        <div>
        <div class="row">
            <h4 class="col-10">Configura tu pago</h4>
            <button class="col-2 btn backBtn">Regresar</button>
        </div>
        <p>Ingresa el método de pago que desaes utilizar como pago predeterminado. El cargo del costo del paquete seleccionado se hara automaticamente cada mes.</p>
        <br>
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 offset-lg-2 ">
                <div>
                    <div class="col-md-12 card active">
                        <br>
                        <?php $form = ActiveForm::begin(['action' => ['plataforma/addcard'],'id' => 'payment-form']);?>
                        <!-- <form action="addcard" method="POST" id="payment-form" style="padding-top:36px; padding-bottom:36px;"> -->
                            <input type="hidden" name="token_id" id="token_id">
                            <?= $form->field($model, 'paquete_id')->hiddenInput(['value'=>'abc value', 'id'=>'paquete_id_form'])->label(false); ?>
                            <div class="container">
                                <div class="container">
                                    <div class="row">
                                        <div class="credit col-3">
                                            <h6>Crédito</h6>
                                            <img src="<?php echo Yii::getAlias('@frontendWebroot/web/images/cards1.png') ?>" width="100%"/>
                                        </div>
                                        <div class="debit col-9">
                                            <h6>Débito</h6>
                                            <img src="<?php echo Yii::getAlias('@frontendWebroot/web/images/cards2.png') ?>" width="100%"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="container" style="padding-top:16px;">
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <!-- <label>Nombre del titular</label> -->
                                            <?= $form->field($model, 'titular')->textInput()->label('Nombre del Titular') ?>
                                        </div>
                                        <div class="col-md-6">
                                            <!-- <label>Número de tarjeta</label> -->
                                            <?= $form->field($model, 'numero_tarjeta')->textInput()->label('Numero de Tarjeta') ?>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!-- <label>Fecha de expiración</label> -->
                                            <div class="row col-12">
                                                <?= $form->field($model, 'mes_expiracion')->textInput()->label('Mes') ?>    
                                                <?= $form->field($model, 'ano_expiracion')->textInput()->label('Ano') ?>  
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <!-- <label>Código de seguridad</label> -->
                                            <div class="row col-12">
                                                <?= $form->field($model, 'codigo_seguridad')->textInput()->label('Codigo de Seguridad') ?>  
                                                <!-- <img class="col-md-9" src="<?php echo Yii::getAlias('@frontendWebroot/web/images/cvv.png') ?>"/> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="openpay col-md-10 offset-md-2 row">
                                    <div class="logo col-md-5">Transacciones realizadas vía:
                                        <img src="<?php echo Yii::getAlias('@frontendWebroot/web/images/openpay.png') ?>" width="auto" style="object-fit:contain;"/>
                                    </div>
                                    <div class="shield col-md-7 row">
                                        <img class="col-3" src="<?php echo Yii::getAlias('@frontendWebroot/web/images/security.png') ?>" width="auto" style="object-fit:none;"/>
                                        <p>Tus pagos se realizan de forma segura con encriptación de 256 bits</p>
                                    </div>
                                </div>
                            </div>
                        <br>
                    </div>  
                </div>
            </div>
        </div>
        <div class="detallesCompra card col-12 col-lg-6 offset-lg-3">
            <div style="padding:16px;">
                <h5 style="text-align:center">Resumen de tu suscripción</h5>
                <div class="container">
                    <div class="row">
                        <div class="col-md-8">        
                            <p>Paquete:</p>
                        </div>
                        <div class="col-md-4">        
                            <p class="package-info" id="selectedPackageDescription"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">        
                            <p>Precio: </p>
                        </div>
                        <div class="col-md-4">        
                            <p class="package-info" id="selectedPackageDescription2"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">        
                            <p>Número de usuarios: </p>
                        </div>
                        <div class="col-md-4">        
                            <p class="package-info" id="selectedPackageDescription3"></p>
                        </div>
                    </div>
                </div>
                <div class="extrea-info">
                    <p style="padding-top:8px">Hiker11 está obligado por ley a recaudar los impuestos sobre las transacciones de las compras realizadas en determinadas jurisdicciones fiscales.</p>
                    <p>Al completar la compra, aceptas estas Condiciones de uso.</p>
                </div>
                <?= Html::submitButton('Realizar Pago', ['class' => 'btn pay-button col-12', 'name' => 'login-button']); ?>
            </div>
           
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php }?>


<?php if ($isSuscriptionDetected) {?>
<!-- Suscription detected -->
    <!-- <div>
        <h5>Detalles de Suscripcion</h5><br>
        <div class="card">
            <div class="card-body">
            <!-- <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
                <li class="nav-item">
                    <a href="javascript:void();" data-target="#profile" data-toggle="pill" class="nav-link active"><i class="icon-user"></i> <span class="hidden-xs">Perfil</span></a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void();" data-target="#messages" data-toggle="pill" class="nav-link"><i class="icon-envelope-open"></i> <span class="hidden-xs">Mensajes</span></a>
                </li>
            </ul> -->
            <!-- <div class="tab-content p-3">
                <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Paquete</label>
                    <div class="col-lg-9">
                        <input class="form-control" type="text" name="nombre">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Estatus</label>
                    <div class="col-lg-9">
                        <input class="form-control" type="text" name="apellido">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Metodo de pago</label>
                    <div class="col-lg-9">
                        <input class="form-control" type="email" name="email" >
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Usuario</label>
                    <div class="col-lg-9">
                        <input class="form-control" type="username" name="username">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12 text-right">
                        <button type="submit" class="btn btn-success" name="guardar">Ok</button>
                    </div>
                </div>
            </div>
        </div>
    </div> --> 
    <div class="container">
        <h5>Detalles de suscripcion</h5><br>
        <div class="col-12">
            <div class="row elementos seccion">
                <div class="col-md-4">
                    <p>Membresia</p>
                    <button class="btn btn-primary">Cancelar Membresia</button>
                </div>
                <div class="col-md-4">
                    <p>Email</p>
                    <p>Password</p>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-4">
                    <p>Detalles del Plan</p>
                </div>
                <div class="col-md-4">
                    <div>
                        <p>Nombre: <?php echo $paquete->nombre;?></p>
                        <p>Usuarios: <?php echo $paquete->max_users;?></p>
                        <P>Precio: $<?php echo $paquete->precio;?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <p class="rightElements">Cambiar Plan</p><br>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-4">
                    <p>Proximo Pago</p>
                </div>
                <div class="col-md-4">
                    <p><?php echo $suscripcion->charge_date;?></p>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-4">
                    <p>Metodo de pago</p>
                </div>
                <div class="col-md-4">
                    <p><?php echo $suscripcion->card->brand;?> <?php echo $suscripcion->card->card_number;?></p>
                </div>
                <div class="col-md-4">
                    <p class="rightElements">Cambiar metodo de pago</p><br>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-4">
                    <p>Estatus</p>
                </div>
                <div class="col-md-4">
                    <p><?php echo $suscripcion->status;?></p>
                </div>
                <div class="col-md-4">
                </div>
            </div>
        </div>
    </div>
<?php }?>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>

<script>

var step = 1;
var selectedPackageId = 0;
var selectedPrice = 0;
var selectedPackageName = ""
var selectedMaxUsers = 0

$( document ).ready(function() {
    hiddeAllSteps()
    onStepChenged()
    selectFirst()

    $(".selectPackageBtn").click(function(){
        selectedPackageId = $(this).attr("selectedPackageId")
        selectedPackageName = $(this).attr("selectedPackageName")
        selectedMaxUsers = $(this).attr("selectedMaxUsers")
        selectedPrice = $(this).attr("selectedPrice")
        onSelectedPackage()
    });
    $(".continueBtn").click(function(){
        $('#paquete_id_form').val(selectedPackageId)
        $("#selectedPackageDescription").text(selectedPackageName)
        $("#selectedPackageDescription2").text("$"+selectedPrice+"/mes")
        $("#selectedPackageDescription3").text(selectedMaxUsers)
        step = 2;
        onStepChenged()
    });
    function onSelectedPackage(){
        removeSelectedStyles()
        addSelectedStyleForSelectedPackage()
    }

    $(".backBtn").click(function(){
        step = step - 1;
        onStepChenged()
    });

    function onStepChenged(){
        updateCurrentStepIndicator()
        hiddeAllSteps()
        switch (step) {
            case 2:
                $("#secondStepContainer").show()
                break;
            case 3:
                $("#thirdStepContainer").show()
                break;
            default:
                $("#firstStepContainer").show()
                break;
        }
    }

    function hiddeAllSteps(){
        $(".steps-container").hide()
    }

    function updateCurrentStepIndicator(){
        $("#currentStepIndicator").text("Paso "+ step + " de 2")
        
    }

    function removeSelectedStyles(){
        $(".package-button-item").removeClass("selected-package-button")
        $(".package-button-item").addClass("package-button")
        $(".package-item").removeClass("selected-package")
        $(".package-item").addClass("package")
    }

    function addSelectedStyleForSelectedPackage(){
        $("#btn-"+selectedPackageId).addClass("selected-package-button")
        $("#btn-"+selectedPackageId).removeClass("package-button")
        $(".item-"+selectedPackageId).addClass("selected-package")
        $(".item-"+selectedPackageId).removeClass("package")
    }

    function selectFirst(){
        selectedPackageId = $(".package-button-item").first().attr("selectedPackageId")
        selectedPackageName = $(".package-button-item").first().attr("selectedPackageName")
        selectedMaxUsers = $(".package-button-item").first().attr("selectedMaxUsers")
        selectedPrice = $(".package-button-item").first().attr("selectedPrice")
        onSelectedPackage()
    }
});




</script>
