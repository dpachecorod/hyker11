<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\Clientes;
use common\models\TiposClientes;
use common\models\UsuariosClientes;

/**
 * UsuariosClientesController implements the CRUD actions for UsuariosClientes model.
 */

class UsuariosClientesController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'nuevo', 'editar', 'eliminar'],
                        'allow' => true,
                        'roles' => ['@'],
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

    public function actionIndex($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][5])) {
            $cliente = Clientes::findOne($id);

            $modeloClientes = UsuariosClientes::find()->where('id_cliente = '.$id.' AND status = 10')->orderBY(['apellido' => SORT_ASC, 'nombre' => SORT_ASC]);
            $clientesDataProvider = new ActiveDataProvider([
                'query' => $modeloClientes,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('index', [
                'cliente' => $cliente,
                'clientesDataProvider' => $clientesDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevo($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][6])) {
            $cliente = Clientes::findOne($id);
            $tiposClientes = TiposClientes::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

            if(isset($_POST['guardar'])){
                $usuario = new UsuariosClientes();

                $usuario_existente = UsuariosClientes::find()->where('username LIKE "'.$_POST['username'].'" AND status = 10')->one();

                if(!$usuario_existente){

                    $correo_existente = UsuariosClientes::find()->where('email LIKE "'.$_POST['email'].'" AND status = 10')->one();

                    if(!$correo_existente){
                        $usuario->id_tipo_cliente = $_POST['id_tipo_cliente'];
                        $usuario->id_cliente = $id;
                        $usuario->nombre = $_POST['nombre'];
                        $usuario->apellido = $_POST['apellido'];
                        $usuario->username = $_POST['username'];
                        $usuario->setPassword('2f2019');
                        $usuario->generateAuthKey();
                        $usuario->email = $_POST['email'];
                        $usuario->status = 10;
                        $usuario->created_at = time();
                        $usuario->updated_at = time();
                        if($usuario->save(false)){
                            Yii::$app->session->setFlash('success', 'Usuario creado correctamente.');
                        }else{
                            Yii::$app->session->setFlash('error', 'No se pudo crear el usuario.');
                        }
                    }else{
                        Yii::$app->session->setFlash('error', 'Email ya existente.');
                    }
                }else{
                    Yii::$app->session->setFlash('error', 'Nombre de usuario ya existente.');
                }

                return $this->redirect(['usuarios-clientes/index', 'id' => $id]);
            }

            return $this->render('nuevo', [
                'cliente' => $cliente,
                'tiposClientes' => $tiposClientes
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][13])) {
            $usuario = UsuariosClientes::findOne($id);
            $cliente = Clientes::findOne($usuario->id_cliente);
            $tiposClientes = TiposClientes::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

            if(isset($_POST['guardar'])){
                $usuario->id_tipo_cliente = $_POST['id_tipo_cliente'];
                $usuario->nombre = $_POST['nombre'];
                $usuario->apellido = $_POST['apellido'];
                $usuario->username = $_POST['username'];
                $usuario->updated_at = time();

                $usuario_existe = UsuariosClientes::find()->where('username LIKE "'.$_POST['username'].'" AND id != '.$id)->one();

                if(!$usuario_existe && trim($_POST['username']) != ''){
                    $usuario->username = $_POST['username'];

                    $correo_existente = UsuariosClientes::find()->where('email LIKE "'.$_POST['email'].'" AND id != '.$id)->one();
                    if(!$correo_existente){
                        $usuario->email = $_POST['email'];

                        if($usuario->save(false)){
                            Yii::$app->session->setFlash('success', 'Usuario editado correctamente.');
                        }else{
                            Yii::$app->session->setFlash('error', 'No se pudo editar el usuario.');
                        }
                    }else{
                        Yii::$app->session->setFlash('error', 'Email ya existente.');
                    }
                }else{
                    Yii::$app->session->setFlash('error', 'Nombre de usuario ya existente.');
                    $usuario = UsuariosClientes::findOne(\Yii::$app->user->getId());
                }

                return $this->redirect(['usuarios-clientes/index', 'id' => $cliente->id]);
            }

            return $this->render('editar', [
                'usuario' => $usuario,
                'cliente' => $cliente,
                'tiposClientes' => $tiposClientes
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][14])) { 
            $usuario = UsuariosClientes::findOne($id);

            $usuario->status = 0;
            $usuario->save(false);

            return $this->redirect(['usuarios-clientes/index', 'id' => $usuario->id_cliente]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }
}
