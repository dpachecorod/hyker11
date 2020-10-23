<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\UsuariosClientes;
use common\models\TiposClientes;
use common\models\Paquetes;

/**
 * UsuariosController implements the CRUD actions for UsuariosClientes model.
 */

class UsuariosController extends Controller
{

    public $layout = 'dashboard';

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
        $modeloUsuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['id_tipo_cliente' => SORT_ASC, 'apellido' => SORT_ASC, 'nombre' => SORT_ASC]);
        $usuariosDataProvider = new ActiveDataProvider([
            'query' => $modeloUsuarios,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $suscp = Yii::$app->user->getIdentity()->getLocalSuscription();
        $paquete = Paquetes::findOne($suscp->id_paquete);

        return $this->render('index', [
            'usuariosDataProvider' => $usuariosDataProvider,
            'maxUsers' => $paquete->max_users,
            'currentUsers'=> UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->count()
        ]);
    }

    public function actionNuevo()
    {


        if(isset($_POST['guardar'])){
            $suscp = Yii::$app->user->getIdentity()->getLocalSuscription();
            $paquete = Paquetes::findOne($suscp->id_paquete);
            $max = $paquete->max_users;
            $actuales = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->count();
            if($actuales >= $max){
                Yii::$app->session->setFlash('error', 'Lo siento, has alcanzado tu limite de usuarios.');
                return $this->redirect(['usuarios/index']);
            }

            $usuario = new UsuariosClientes();

            $usuario_existente = UsuariosClientes::find()->where('username LIKE "'.$_POST['username'].'"')->one();

            if(!$usuario_existente){

                $correo_existente = UsuariosClientes::find()->where('email LIKE "'.$_POST['email'].'"')->one();

                if(!$correo_existente){
                    $usuario->id_tipo_cliente = $_POST['id_tipo_usuario'];
                    $usuario->id_cliente = \Yii::$app->user->getIdentity()->id_cliente;
                    $usuario->nombre = $_POST['nombre'];
                    $usuario->apellido = $_POST['apellido'];
                    $usuario->username = $_POST['username'];
                    $usuario->setPassword($_POST['password']);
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

            return $this->redirect(['usuarios/index']);
        }

        $tiposUsuarios = TiposClientes::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

        return $this->render('nuevo', [
            'tiposUsuarios' => $tiposUsuarios,
        ]);
    }

    public function actionEditar($id)
    {        
        $usuario = UsuariosClientes::findOne($id);

        if(isset($_POST['guardar'])){
            $usuario->id_tipo_cliente = $_POST['id_tipo_usuario'];
            $usuario->nombre = $_POST['nombre'];
            $usuario->apellido = $_POST['apellido'];
            $usuario->updated_at = time();

            $usuario_existe = UsuariosClientes::find()->where('username LIKE "'.$_POST['username'].'" AND id != '.$id)->one();
            if(!$usuario_existe && trim($_POST['username']) != ''){
                $usuario->username = $_POST['username'];

                $correo_existente = UsuariosClientes::find()->where('email LIKE "'.$_POST['email'].'" AND id != '.$id)->one();
                if(!$correo_existente){
                    $usuario->email = $_POST['email'];
                    if(isset($_POST['modificar_password'])){
                        $usuario->setPassword($_POST['password']);
                        $usuario->generateAuthKey();
                    }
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

            return $this->redirect(['usuarios/index']);
        }

        $tiposUsuarios = TiposClientes::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC])->all();

        return $this->render('editar', [
            'usuario' => $usuario,
            'tiposUsuarios' => $tiposUsuarios,
        ]);
    }

    public function actionEliminar($id)
    {        
        $usuario = UsuariosClientes::findOne($id);

        $usuario->status = 0;
        $usuario->save(false);

        return $this->redirect(['usuarios/index']);
    }
}