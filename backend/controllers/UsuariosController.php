<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\Usuarios;
use common\models\TiposUsuarios;

/**
 * UsuariosController implements the CRUD actions for Usuarios model.
 */

class UsuariosController extends Controller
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

    public function actionIndex()
    {
        try {
          if (isset(Yii::$app->session['permisos'][9])) {
            $modeloUsuarios = Usuarios::find()->where('status = 10')->orderBY(['apellido' => SORT_ASC, 'nombre' => SORT_ASC]);
            $usuariosDataProvider = new ActiveDataProvider([
                'query' => $modeloUsuarios,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('index', [
                'usuariosDataProvider' => $usuariosDataProvider,
            ]);
          }


        } catch (\Exception $exception) {
            var_dump($exception);
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                //return $this->render('../site/error', ['exception' => $exception, 'statusCode' => 404, 'name' => "No name", 'message' => $message, 'flag' => $flag]);
            }
        }
    }


    public function actionNuevo()
    {
        try {
          if (isset(Yii::$app->session['permisos'][10])) {
            if(isset($_POST['guardar'])){
                $usuario = new Usuarios();

                $usuario->id_tipo_usuario = $_POST['id_tipo_usuario'];
                $usuario->nombre = $_POST['nombre'];
                $usuario->apellido = $_POST['apellido'];
                $usuario->username = $_POST['username'];
                $usuario->setPassword($_POST['password']);
                $usuario->generateAuthKey();
                $usuario->email = $_POST['email'];
                $usuario->status = 10;
                $usuario->created_at = time();
                $usuario->updated_at = time();

                $usuario->save(false);

                return $this->redirect(['usuarios/index']);
            }

            $tiposUsuarios = TiposUsuarios::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

            return $this->render('nuevo', [
                'tiposUsuarios' => $tiposUsuarios,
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
          if (isset(Yii::$app->session['permisos'][11])) {
            $usuario = Usuarios::findOne($id);

            if(isset($_POST['guardar'])){
                $usuario->id_tipo_usuario = $_POST['id_tipo_usuario'];
                $usuario->nombre = $_POST['nombre'];
                $usuario->apellido = $_POST['apellido'];
                $usuario->email = $_POST['email'];
                $usuario->updated_at = time();

                $usuario_existe = Usuarios::find()->where('username LIKE "'.$_POST['username'].'" AND id != '.$id)->one();
                if(!$usuario_existe && trim($_POST['username']) != ''){
                    $usuario->username = $_POST['username'];
                    if(isset($_POST['modificar_password'])){
                        $usuario->setPassword($_POST['password']);
                        $usuario->generateAuthKey();
                    }
                    $usuario->save(false);

                    return $this->redirect(['usuarios/index']);
                }else{
                    $usuario = Usuarios::findOne(\Yii::$app->user->getId());
                }
            }

            $tiposUsuarios = TiposUsuarios::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

            return $this->render('editar', [
                'usuario' => $usuario,
                'tiposUsuarios' => $tiposUsuarios,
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
          if (isset(Yii::$app->session['permisos'][12])) {
            $usuario = Usuarios::findOne($id);

            $usuario->status = 0;
            $usuario->save(false);

            return $this->redirect(['usuarios/index']);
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
