<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\UsuariosClientes;
use common\models\MensajesClientes;
use common\models\Clientes;
use common\models\Sectores;
use common\models\Planeaciones;
use common\models\PlaneacionMeses;
use frontend\models\SignupForm;
use frontend\models\AddCardForm;
use common\models\ClientesLoginForm;
use common\models\Paquetes;
use common\models\Suscripciones;
use common\models\OpenPayManager;

class PlataformaController extends Controller
{

    public $layout = 'dashboard';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'perfil', 'guardar-foto-usuario', 'configuracion', 'guardar-foto-cliente','suscripcion','cancelarsusc','terminos'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
                'denyCallback' => function($rule, $action){
                    return $action->controller->redirect('login');
                },
                'except'=> ['registro','login','signup','auth','card', 'addcard'],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex()
    {

        $this->layout = 'dashboard_sb';

        $seccion = SeccionesHiker::findOne('1');

        return $this->render('index', [
            'seccion' => $seccion,
        ]);
    }
    public function actionAuth()
    {
        /*if (!Yii::$app->user->isGuest) {
            //return $this->goHome();
            return $this->renderPartial('login', [
                
            ]);
        }*/
        $model = new ClientesLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
            Yii::$app->session['tipo'] = $usuario->id_tipo_cliente;
            Yii::$app->session->setFlash('success', 'Sesión iniciada, bienvenido.');
            return $this->redirect(['plataforma/index']);
            //return $this->goBack();
        } else {
            $model->password = '';

            Yii::$app->session->setFlash('error', 'Datos de acceso incorrectos.');

            return $this->renderPartial('login', [
                'model' => $model,
            ]);
        }
       
    }
    public function actionPerfil()
    {
        $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());

        if(isset($_POST['guardar'])){

            $usuario->nombre = $_POST['nombre'];
            $usuario->apellido = $_POST['apellido'];

            $usuario_existe = UsuariosClientes::find()->where('username LIKE "'.$_POST['username'].'" AND id != '.\Yii::$app->user->getId().' AND status = 10')->one();
            if(!$usuario_existe && trim($_POST['username']) != ''){
                $correo_existe = UsuariosClientes::find()->where('email LIKE "'.$_POST['email'].'" AND id != '.\Yii::$app->user->getId().' AND status = 10')->one();
                if(!$correo_existe){
                    $usuario->email = $_POST['email'];
                    $usuario->username = $_POST['username'];
                    if(isset($_POST['modificar_password'])){
                        $usuario->setPassword($_POST['password']);
                        $usuario->generateAuthKey();
                    }
                    $usuario->save(false);
                }else{
                    $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
                }
            }else{
                $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
            }
        }

        $modeloMensajes = MensajesClientes::find()->where('id_destinatario = '.\Yii::$app->user->getId().' AND eliminado = 0')->orderBY(['fecha' => SORT_DESC]);
        $mensajesDataProvider = new ActiveDataProvider([
            'query' => $modeloMensajes,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        return $this->render('perfil', [
            'usuario' => $usuario,
            'mensajesDataProvider' => $mensajesDataProvider,
        ]);
    }

    public function actionGuardarFotoUsuario(){

        $respuesta = array();

        if (isset($_POST['id_usuario'])) {
            $modeloUsuario = UsuariosClientes::findOne($_POST['id_usuario']);

            if(isset($_FILES['foto_usuario']['type'])){
                $validextensions = array('jpeg', 'jpg', 'png');
                $temporary = explode('.', $_FILES['foto_usuario']['name']);
                $file_extension = end($temporary);
                if (((strtolower($_FILES['foto_usuario']['type']) == 'image/jpg') || (strtolower($_FILES['foto_usuario']['type']) == 'image/jpeg') || (strtolower($_FILES['foto_usuario']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                    if ($_FILES['foto_usuario']['error'] > 0){
                        $respuesta['respuesta_foto']=false;
                    }else{
                        $modeloUsuario->createDir();
                        if(file_exists($modeloUsuario->getUrl())){
                            $modeloUsuario->deleteImage();
                        }
                        $sourcePath = $_FILES['foto_usuario']['tmp_name'];
                        $targetPath = $modeloUsuario->getPath();
                        if(move_uploaded_file($sourcePath,$targetPath)){
                            $respuesta['respuesta_foto'] = true;
                        }else{
                            $respuesta['respuesta_foto'] = false;
                        }
                    }
                }else{
                    $respuesta['respuesta_foto'] = false;
                }
            }

            $json = json_encode($respuesta);
            print_r($json);
            exit();
        }else{
            $respuesta['respuesta_foto']=false;
            $json = json_encode($respuesta);
            print_r($json);
            exit();
        }
    }

    public function actionConfiguracion(){

        $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
        $cliente = Clientes::findOne($usuario->id_cliente);
        $sectores = Sectores::find()->where('eliminado = 0')->orderBY('nombre', SORT_ASC)->all();
        $planeacion = Planeaciones::find()->where('id_cliente = '.$usuario->id_cliente.' AND eliminado = 0')->one();

        if(isset($_POST['guardar'])){

            $mes_actual = strval(date("m"));
            // echo "<pre>";
            // print_r($mes_actual);
            // exit;

            $cliente->id_sector = $_POST['id_sector'];
            $cliente->nombre = $_POST['nombre'];
            $cliente->ingresos = $_POST['ingresos'];
            $cliente->trabajadores = $_POST['trabajadores'];
            $cliente->id_tipo_empresa = $_POST['id_tipo_empresa'];
            $cliente->save(false);

            $fecha_inicio_sep = explode('-', $_POST['fecha_inicio']);
            $fecha_fin_sep = explode('-', $_POST['fecha_fin']);

            if(count($fecha_inicio_sep) == 2 && count($fecha_fin_sep) == 2){
                //Borrar los meses de la planeacion por si acaso
                PlaneacionMeses::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id);

                $planeacion->fecha_inicio = $fecha_inicio_sep[1].'-'.$fecha_inicio_sep[0].'-01';

                if ($mes_actual == '01' || $mes_actual == '03' || $mes_actual == '05' || $mes_actual == '07' || $mes_actual == '08' || $mes_actual == '10' || $mes_actual == '12') {
                    $planeacion->fecha_fin = $fecha_fin_sep[1].'-'.$fecha_fin_sep[0].'-31';
                }

                if ($mes_actual == '02') {
                  if (date("L") == 1) {
                    $planeacion->fecha_fin = $fecha_fin_sep[1].'-'.$fecha_fin_sep[0].'-29';
                  } else {
                    $planeacion->fecha_fin = $fecha_fin_sep[1].'-'.$fecha_fin_sep[0].'-28';
                  }
                }

                if ($mes_actual == '04' || $mes_actual == '06' || $mes_actual == '09' || $mes_actual == '11') {
                    $planeacion->fecha_fin = $fecha_fin_sep[1].'-'.$fecha_fin_sep[0].'-30';
                }
                // $planeacion->fecha_fin = $fecha_fin_sep[1].'-'.$fecha_fin_sep[0].'-01';
                $planeacion->save(false);

                $fecha_inicio_planeacion_sep = explode('-', $planeacion->fecha_inicio);
                $fecha_fin_planeacion_sep = explode('-', $planeacion->fecha_fin);

                $mes_inicio = ltrim($fecha_inicio_planeacion_sep[1], '0');
                $mes_fin = ltrim($fecha_fin_planeacion_sep[1], '0');

                $ano_inicio = ltrim($fecha_inicio_planeacion_sep[0], '0');
                $ano_fin = ltrim($fecha_fin_planeacion_sep[0], '0');

                while (!($mes_inicio == $mes_fin && $ano_inicio == $ano_fin)) {

                    $mes_planeacion = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND ano = '.$ano_inicio.' AND mes = '.$mes_inicio)->one();
                    if(!$mes_planeacion){
                        $mes_planeacion = new PlaneacionMeses();
                        $mes_planeacion->id_planeacion = $planeacion->id;
                    }

                    $mes_planeacion->ano = $ano_inicio;
                    $mes_planeacion->mes = $mes_inicio;
                    $mes_planeacion->eliminado = 0;
                    $mes_planeacion->save(false);

                    if($mes_inicio == 12){
                        $mes_inicio = 0;
                        $ano_inicio++;
                    }

                    $mes_inicio++;
                    $contador_meses++;
                }

                if($mes_inicio == $mes_fin && $ano_inicio == $ano_fin){
                    $mes_planeacion = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND ano = '.$ano_inicio.' AND mes = '.$mes_inicio)->one();
                    if(!$mes_planeacion){
                        $mes_planeacion = new PlaneacionMeses();
                        $mes_planeacion->id_planeacion = $planeacion->id;
                    }

                    $mes_planeacion->ano = $ano_inicio;
                    $mes_planeacion->mes = $mes_inicio;
                    $mes_planeacion->eliminado = 0;
                    $mes_planeacion->save(false);
                }
            }
        }

        return $this->render('configuracion', [
            'cliente' => $cliente,
            'sectores' => $sectores,
            'planeacion' => $planeacion,
        ]);
    }

    public function actionGuardarFotoCliente(){

        $respuesta = array();

        if (isset($_POST['id_cliente'])) {
            $modeloCliente = Clientes::findOne($_POST['id_cliente']);

            if(isset($_FILES['foto_cliente']['type'])){
                $validextensions = array('jpeg', 'jpg', 'png');
                $temporary = explode('.', $_FILES['foto_cliente']['name']);
                $file_extension = end($temporary);
                if (((strtolower($_FILES['foto_cliente']['type']) == 'image/jpg') || (strtolower($_FILES['foto_cliente']['type']) == 'image/jpeg') || (strtolower($_FILES['foto_cliente']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                    if ($_FILES['foto_cliente']['error'] > 0){
                        $respuesta['respuesta_foto']=false;
                    }else{
                        $modeloCliente->createDir();
                        if(file_exists($modeloCliente->getUrl())){
                            $modeloCliente->deleteImage();
                        }
                        $sourcePath = $_FILES['foto_cliente']['tmp_name'];
                        $targetPath = $modeloCliente->getPath();
                        if(move_uploaded_file($sourcePath,$targetPath)){
                            $respuesta['respuesta_foto'] = true;
                        }else{
                            $respuesta['respuesta_foto'] = false;
                        }
                    }
                }else{
                    $respuesta['respuesta_foto'] = false;
                }
            }

            $json = json_encode($respuesta);
            print_r($json);
            exit();
        }else{
            $respuesta['respuesta_foto']=false;
            $json = json_encode($respuesta);
            print_r($json);
            exit();
        }
    }
    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ( $user ) {
                if (Yii::$app->getUser()->login($user)) {
                    $this->layout = 'dashboard_sb';
                    $seccion = SeccionesHiker::findOne('1');

                    return $this->render('index', [
                        'seccion' => $seccion,
                    ]);
                }
            }
        }

        return $this->renderPartial('registro', [
        'model' => $model,
        ]);
    }

    public function actionLogin()
    {
        return $this->renderPartial('login');
    }
    public function actionRegistro()
    {
        return $this->renderPartial('registro');
        
    }
    public function actionPagoform()
    {
        // return $this->renderPartial('pagoform');
        return "hola";
        
    }
    public function actionCard()
    {
        return $this->render('card');
    }
    public function actionSuscripcion(){
        $cliente = Clientes::findOne(Yii::$app->user->identity->id_cliente);
        $suscrip = Suscripciones::find()->where(['id_cliente' => $cliente->id])->one();
        $data = array();
        $isSuscriptionDetected = false;
        if(is_null($suscrip) || !Yii::$app->user->identity->suscripcionValida()){
            $paquetes = Paquetes::find() ->where('eliminado = 0' )->orderBY(['precio' => SORT_ASC]) ->all();
            $data['paquetes'] = $paquetes;
        }else{
            $paquete = Paquetes::findOne( $suscrip->id_paquete);
            $isSuscriptionDetected = true;
            $data['paquete'] = $paquete;
            $op = new OpenPayManager();
            $suscrip = $op->getSubscription($cliente->id_openpay,$suscrip->id_openpay);
            $data['suscripcion'] = $suscrip;
        }
        $data['isSuscriptionDetected'] = $isSuscriptionDetected;
        return $this->render('suscripcion', $data);
    }

    public function actionAddcard(){
	//$data = Yii::$app->request->post();
return $this->renderPartial('login');
        /*$model = new AddCardForm();
        $suscrip = "";
        if ($model->load(Yii::$app->request->post())) {
            $suscrip = $model->save();
            if(!is_string($suscrip) && $suscrip == true){
                Yii::$app->session->setFlash('success', 'Tu suscripción se creó de manera exitosa');
                return $this->redirect(['plataforma/suscripcion']);
            }
        }
        $paquetes = Paquetes::find()
        ->where('eliminado = 0' )->orderBY(['precio' => SORT_ASC])
        ->all();
        $selectedPackage = null;
        foreach ($paquetes as $key => $value) {
            if($value->id_paquete == $model->paquete_id){
                $selectedPackage = $value;
            }
        }
        $isSuscriptionDetected = false;
        return $this->render('suscripcion', ['paquetes' =>$paquetes, 'isSuscriptionDetected' => $isSuscriptionDetected,
            'model' => $model,'openpayError' => $suscrip, 'step'=>2, 'selectedPackage' => $selectedPackage
        ]);*/
    }
    public function actionCancelarsusc(){
        $opManager = new OpenPayManager();
        $cliente = Yii::$app->user->identity->obtenerCliente();
        $suscrip = Yii::$app->user->identity->getLocalSuscription();
        $respuesta = $opManager->cancelarSuscripcion($cliente->id_openpay, $suscrip->id_openpay);
        if(!is_string($respuesta)){
            Yii::$app->session->setFlash('error', $respuesta);
        }else{
            Yii::$app->session->setFlash('success', 'Tu suscripción se cancelo correctamente');
        }
        return $this->actionSuscripcion();
    }

    public function beforeAction($action) {
        if($action->actionMethod != "actionAddcard") return parent::beforeAction($action);
        if ($formTokenValue = Yii::$app->request->post("token-param")) {
            $sessionTokenValue = Yii::$app->session->get("token-param");
            if ($formTokenValue != $sessionTokenValue ) {
                return false;
            }else{
                Yii::$app->session->remove("token-param");
                return parent::beforeAction($action);
            }
        }
    
    }
    public function actionTerminos(){
        return $this->render('terminos');
    }
}
