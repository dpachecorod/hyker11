<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\Clientes;
use common\models\Sectores;
use common\models\Planeaciones;
use common\models\UsuariosClientes;
use common\models\Suscripciones;
use common\models\Paquetes;

/**
 * ClientesController implements the CRUD actions for Clientes model.
 */

class ClientesController extends Controller
{
    public $enableCsrfValidation = false;

// $usuario = \Yii::$app->user->getIdentity();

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
          if (isset(Yii::$app->session['permisos'][2])) {
            $modeloClientes = Clientes::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC]);
            $clientesDataProvider = new ActiveDataProvider([
                'query' => $modeloClientes,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('index', [
                'clientesDataProvider' => $clientesDataProvider,
            ]);
          }
          


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;
                $statusCode = 404;
                $name = "";
                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionNuevo()
    {
        try {
          if (isset(Yii::$app->session['permisos'][3])) {

            if(isset($_POST['guardar'])){
                $cliente = new Clientes();

                $cliente->nombre = $_POST['nombre'];
                $cliente->id_sector = $_POST['id_sector'];
                $cliente->ingresos = $_POST['ingresos'];
                $cliente->trabajadores = $_POST['trabajadores'];
                $cliente->fecha_registro = date('Y-m-d');

                $cliente->save(false);



                $paquetes = Paquetes::find()
                        ->where('eliminado = 0' )
                        ->orderBY(['precio' => SORT_ASC])
                        ->all();

                $suscripN = new Suscripciones();
                $suscripN->id_paquete = $paquetes[0]->id_paquete;
                $suscripN->id_cliente = $cliente->id;
                $suscripN->id_openpay = "FREE";
                $suscripN->save(false);
                

                $planeacion = new Planeaciones();

                $planeacion->id_cliente = $cliente->id;
                $planeacion->descripcion = '';
                $planeacion->fecha = date('Y-m-d');
                $planeacion->fecha_inicio = date('Y-m').'-01';

                // Variable para verificar el mes y asignar como "fecha_fin" el último día del mes
                // también se valida año bisiesto
                $mes_actual = strval(date("m"));

                if ($mes_actual == '01' || $mes_actual == '03' || $mes_actual == '05' || $mes_actual == '07' || $mes_actual == '08' || $mes_actual == '10' || $mes_actual == '12') {
                    $planeacion->fecha_fin = date('Y-m').'-31';
                }

                if ($mes_actual == '02') {
                  if (date("L") == 1) {
                    $planeacion->fecha_fin = date('Y-m').'-29';
                  } else {
                    $planeacion->fecha_fin = date('Y-m').'-28';
                  }
                }

                if ($mes_actual == '04' || $mes_actual == '06' || $mes_actual == '09' || $mes_actual == '11') {
                    $planeacion->fecha_fin = date('Y-m').'-30';
                }

                $planeacion->save(false);

                return $this->redirect(['clientes/index']);
            }

            $sectores = Sectores::find()->where('eliminado = 0')->all();

            return $this->render('nuevo', [
                'sectores' => $sectores,
            ]);

          }

        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;
                $statusCode = 401;
                $name = "";

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][4])) {
            $cliente = Clientes::findOne($id);

            if(isset($_POST['guardar'])){
                $cliente->nombre = $_POST['nombre'];
                $cliente->id_sector = $_POST['id_sector'];
                $cliente->ingresos = $_POST['ingresos'];
                $cliente->trabajadores = $_POST['trabajadores'];

                $cliente->save(false);

                return $this->redirect(['clientes/index']);
            }

            $sectores = Sectores::find()->where('eliminado = 0')->all();

            return $this->render('editar', [
                'cliente' => $cliente,
                'sectores' => $sectores,
            ]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;
                $statusCode = 402;
                $name = "";

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEliminar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][7])) {
            $cliente = Clientes::findOne($id);

            $cliente->eliminado = 1;
            if($cliente->save(false)){
                UsuariosClientes::updateAll(['status' => '0'], 'id_cliente = '.$cliente->id);
            }

            return $this->redirect(['clientes/index']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;
                $statusCode = 403;
                $name = "";
                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }
}

