<?php
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use frontend\models\AddCardForm;
use yii\helpers\Html;
if (!isset($model)) {
    $model = new AddCardForm();
}

 $this->title = 'Suscripción';
 
 $this->registerJsFile('https://resources.openpay.mx/lib/openpay-js/1.2.38/openpay.v1.min.js');

 if (!$isSuscriptionDetected ) {?>
<!-- No suscription detected -->

<P><?php if(isset($error))echo $error;?>
<div class="col-12 col-sm-12 col-md-12 col-lg-8 offset-lg-2">
    <p id="currentStepIndicator"></p>
    <div id="firstStepContainer" class="steps-container">
        <h4>Selecciona el plan ideal para tu organización</h4>
        <p>Elige el plan que sea de tu interés en función del numero de usuarios que van a participar en tu participación.</p><br><br>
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
        <p style="font-size:small;">Hiker11 es un sistema de gestión de planeación estratégica que te permite dar seguimiento a tu planeación, te recomendamos que tus directores, gerentes y responsables de área tengan acceso al sistema, ya que te permitirá tener mayor control de tu equipo. Si requieres un proceso presencial de implementación y consultoría estratégica, contáctanos para entender tus necesidades.</p>
        <br>
        <button class="btn btn-next col-md-6 offset-md-3 continueBtn">Continuar</button>
    </div>
    <div id="secondStepContainer" class="steps-container">
        <div>
        <div class="row">
            <h4 class="col-10">Configura tu pago</h4>
            <button class="col-2 btn backBtn">Regresar</button>
        </div>
        <p>Ingresa el método de pago de tu preferencia, recuerda que se harán cargos automáticos de manera mensual, y que podrás cancelar tu suscripción cuando así lo deseas.</p>
        <br>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 offset-lg-3 alert alert-danger">
                <p class="errorMessage">
                    <?php if(isset($openpayError)){ 
                        echo $openpayError;
                    }?>
                </p>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-8 offset-lg-2 ">
                <div>
                    <div class="col-md-12 card active">
                        <br>
                        <form>
                            <input type="hidden" name="token_id" id="token_id">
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
                                        <div class="form-group field-addcardform-titular required has-error">
                                            <label class="control-label" for="addcardform-titular">Nombre del Titular</label>
                                            <input type="text" id="addcardform-titular" class="form-control" name="AddCardForm[titular]" aria-required="true" aria-invalid="true">

                                            <p class="help-block help-block-error">Titular no puede estar vacío.</p>
                                        </div>
                                            <input type="text" id="titular"  />
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="tarjeta"  />
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!-- <label>Fecha de expiración</label> -->
                                            <div class="row col-12">
                                                <div class="col-6">
                                                    <input type="number" id="mes"  />
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" id="ano"  />
                                                </div> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <!-- <label>Código de seguridad</label> -->
                                            <div class="row col-12">
                                                    <input type="number" id="cv"/>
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
                        <form>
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
                    <p style="padding-top:8px">Al completar la compra se aceptan las condiciones de uso del sistema y el manejo de información de conformidad a nuestro aviso de privacidad.</p>
                </div>
                <button id="submit-btn" class="btn pay-button col-12" type="submit">Realizar Pago<button>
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
                <div class="col-md-6">
                    <p>Membresia</p>
                </div>
                <div class="col-md-6"> 
                    <a id="cancelSuscripBtn" class="btn btn-primary">Cancelar Membresia</a>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-6">
                    <p>Detalles del Plan</p>
                </div>
                <div class="col-md-6">
                    <div>
                        <p>Nombre: <?php echo $paquete->nombre;?></p>
                        <p>Usuarios: <?php echo $paquete->max_users;?></p>
                        <P>Precio: $<?php echo $paquete->precio;?></p>
                    </div>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-6">
                    <p>Proximo Pago</p>
                </div>
                <div class="col-md-6">
                    <p><?php if(is_object($suscripcion)) echo $suscripcion->charge_date;?></p>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-6">
                    <p>Metodo de pago</p>
                </div>
                <div class="col-md-6">
                    <p><?php if(is_object($suscripcion)) echo $suscripcion->card->brand;?> <?php if(is_object($suscripcion)) echo $suscripcion->card->card_number;?></p>
                </div>
            </div>
            <div class="row elementos seccion">
                <div class="col-md-6">
                    <p>Estatus</p>
                </div>
                <div class="col-md-6">
                    <p><?php if(is_object($suscripcion))  echo $suscripcion->status; else echo "Cuenta gratuita"?></p>
                </div>
                <div class="col-md-6">
                </div>
            </div>
        </div>
    </div>
<?php }?>


<div class="modal fade" id="modalConfirmarEliminar">
	<div class="modal-dialog">
		<div class="modal-content border-warning">
			<div class="modal-header bg-warning">
				<h5 class="modal-title text-white">Cancelar Suscripción</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p>¿Estas seguro de que deseas cancelar tu suscripción?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> NO</button>
				<a id="btn_eliminar" href="<?= Url::to(['plataforma/cancelarsusc']) ?>" class="btn btn-success"><i class="fa fa-check-square-o"></i> SI</a>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>

<script>

var step = <?php if(isset($step)) echo $step; else echo 1;?>;
var selectedPackageId = <?php if(isset($selectedPackage)) echo $selectedPackage->id_paquete; else echo 0;?>;
var selectedPrice =  <?php if(isset($selectedPackage)) echo $selectedPackage->precio; else echo 0;?>;
var selectedPackageName =  "<?php if(isset($selectedPackage)) echo $selectedPackage->nombre; else echo "-";?>";
var selectedMaxUsers = <?php if(isset($selectedPackage)) echo $selectedPackage->max_users; else echo 0;?>;
console.log(selectedPackageName)

$( document ).ready(function() {
    OpenPay.setId('mzztcnncqmpakfefjnw3');
    OpenPay.setApiKey('sk_944e0fec358a49ca9942d6aeae3ce528');
    OpenPay.setSandboxMode(true);
    
    hiddeAllSteps()
    onStepChenged()
    loadPackage()

    $("#cancelSuscripBtn").click(function(){
	    $('#modalConfirmarEliminar').modal('show');
    });

    $(".selectPackageBtn").click(function(){
        selectedPackageId = $(this).attr("selectedPackageId")
        selectedPackageName = $(this).attr("selectedPackageName")
        selectedMaxUsers = $(this).attr("selectedMaxUsers")
        selectedPrice = $(this).attr("selectedPrice")
        onSelectedPackage()
    });
    $(".continueBtn").click(function(){
        loadPackage()
        step = 2;
        onStepChenged()
    });
    
    


    function loadPackage(){
        if(selectedPackageId == 0) selectFirst()
        $('#paquete_id_form').val(selectedPackageId)
        $("#selectedPackageDescription").text(selectedPackageName)
        $("#selectedPackageDescription2").text("$"+selectedPrice+"/mes")
        $("#selectedPackageDescription3").text(selectedMaxUsers)
        onSelectedPackage()
    }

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
    

    $("#submit-btn").click(function(){
        titular = $('titular').val()
        tarjeta = $('tarjeta').val()
        mes = $('mes').val()
        ano = $('ano').val()
        cv = $('cv').val()
        console.log(titular, tarjeta, mes,ano, sv)
        OpenPay.token.create({
            "card_number":tarjeta,
            "holder_name":titular,
            "expiration_year":ano,
            "expiration_month":mes,
            "cvv2":cv
        }, result => {
            $.ajax({
                url: 'plataforma/addcard',
                type: 'GET',
                data: {
                    id: result.data.id,
                },
                success: function (data) {
                },
                complete: function(data){
                }
            });
            console.log(result)
        }, error => {
            console.log(error)
        });
    });
});




</script>
