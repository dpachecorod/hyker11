<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;

use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use yii\data\ActiveDataProvider;

use common\models\Usuarios;
use common\models\Funciones;
use common\models\TiposUsuarios;
use common\models\MensajesUsuarios;
use common\models\UsuariosLoginForm;

use yii\base\Exception;
/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['error', 'logout', 'index', 'perfil', 'guardar-foto-usuario','ajax'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['login',],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            // 'error' => [
            //     // 'class' => 'yii\web\ErrorAction',
            //
            // ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {

      try {
        // if (isset(Yii::$app->session['permisos'][41])) {

          return $this->render('index');
        // }



      } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
      }

    }

    public function actionAjax(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      try{
        if (isset($_POST)) {

          $permisos = Yii::$app->session['permisos'];
          return ['session' => $permisos];
        }

      } catch (\Exception $exception) {
        if ($exception !== null) {
            $message = $exception->getMessage();
            $flag = 1;

            return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
        }
      }
    }

    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            $statusCode = $exception->statusCode;
            $name = $exception->getName();
            $message = $exception->getMessage();
            $flag = 0;

            return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
        }
    }

    public function actionPerfil()
    {
        try {
          if (isset(Yii::$app->session['permisos'][129])) {
            $usuario = Usuarios::findOne(\Yii::$app->user->getId());

            if (isset(Yii::$app->session['permisos'][132])) {
              if(isset($_POST['guardar'])){

                  $usuario->nombre = $_POST['nombre'];
                  $usuario->apellido = $_POST['apellido'];
                  $usuario->email = $_POST['email'];

                  $usuario_existe = Usuarios::find()->where('username LIKE "'.$_POST['username'].'" AND id != '.\Yii::$app->user->getId())->one();
                  if(!$usuario_existe && trim($_POST['username']) != ''){
                      $usuario->username = $_POST['username'];
                      if(isset($_POST['modificar_password'])){
                          $usuario->setPassword($_POST['password']);
                          $usuario->generateAuthKey();
                      }
                      $usuario->save(false);
                  }else{
                      $usuario = Usuarios::findOne(\Yii::$app->user->getId());
                  }
              }
            }


            $modeloMensajes = MensajesUsuarios::find()->where('id_destinatario = '.\Yii::$app->user->getId().' AND eliminado = 0')->orderBY(['fecha' => SORT_DESC]);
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

        } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
        }
    }

    public function actionGuardarFotoUsuario(){

        try {
          if (isset(Yii::$app->session['permisos'][130])) {
            $respuesta = array();

            if (isset($_POST['id_usuario'])) {
                $modeloUsuario = Usuarios::findOne($_POST['id_usuario']);

                if(isset($_FILES['foto_usuario']['type'])){
                    $validextensions = array('jpeg', 'jpg', 'png');
                    $temporary = explode('.', $_FILES['foto_usuario']['name']);
                    $file_extension = end($temporary);
                    if (((strtolower($_FILES['foto_usuario']['type']) == 'image/jpg') || (strtolower($_FILES['foto_usuario']['type']) == 'image/jpeg') || (strtolower($_FILES['foto_usuario']['type']) == 'image/png')) && in_array(strtolower($file_extension), $validextensions)) {
                        if ($_FILES['foto_usuario']['error'] > 0){
                            $respuesta['respuesta_foto']=false;
                        }else{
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

        } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
        }
    }

    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {
        try {
          if (!Yii::$app->user->isGuest) {
              return $this->goHome();
          }

          $model = new UsuariosLoginForm();
          if ($model->load(Yii::$app->request->post()) && $model->login()) {

              $usuario = Usuarios::findOne(\Yii::$app->user->getId());

              $permisos = Funciones::find()->select(['funciones.id', 'funciones.tipo', 'funciones.controlador', 'funciones.accion'])->innerJoin('permisos', '`funciones`.`id` = `permisos`.`id_funcion`')->where('permisos.id_tipo_usuario = '.$usuario->id_tipo_usuario.' AND permisos.eliminado = 0')->all();

              $permisos_array = array();
              // for ($i=1; $i < 100; $i++) {
              //     $permisos_array[$i] = array('id' => $i, 'tipo' => '1', 'controlador' => '', 'accion' => '');
              // }

              foreach ($permisos as $permiso) {
                  $permisos_array[$permiso->id] = array('id' => $permiso->id, 'tipo' => $permiso->tipo, 'controlador' => $permiso->controlador, 'accion' => $permiso->accion);
              }

              Yii::$app->session['permisos'] = $permisos_array;

              //Yii::$app->session->setFlash('success', 'Sesión iniciada, bienvenido.');

              return $this->goBack();
          } else {
              $model->password = '';

              //Yii::$app->session->setFlash('error', 'Datos de acceso incorrectos.');

              $this->layout = 'login';
              return $this->render('login', [
                  'model' => $model,
              ]);
          }
        } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
        }
    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        try {
          Yii::$app->user->logout();

          return $this->goHome();
        } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
        }
    }
}
