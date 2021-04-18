<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;

use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use yii\data\ActiveDataProvider;
use common\models\Paquetes;
use common\models\OpenPayManager;

class PaquetesController extends Controller
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index','guardar','nuevo', 'editar','eliminar'],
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
        $modeloClientes = Paquetes::find()->where('eliminado = 0')->orderBY(['precio' => SORT_ASC]);
        $paquetesDataProvider = new ActiveDataProvider
        ([
            'query' => $modeloClientes,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);
        return $this->render('index', [
            'paquetesDataProvider' => $paquetesDataProvider
            ]);
    }
    public function actionNuevo()
    {
        return $this->render('paqueteform');
    }
    public function actionGuardar()
    {
        if(isset($_POST['guardar'] )){
            $paquete = new Paquetes();
            $oPManager = new OpenPayManager();
            if(isset($_POST['id'])){
                $paquete = Paquetes::findOne($_POST['id']);
            }else{
                $paquete->precio = $_POST['precio'];
            }
            $paquete->nombre = $_POST['nombre'];
            $paquete->trial_time = $_POST['trial_time'];
            $paquete->id_unit = 1;
            $paquete->max_users = $_POST['max_users'];
            if(!isset($_POST['id'])){ //new plan
                $opPackage = $oPManager->createPackage($paquete);
                $paquete->openpay_id = $opPackage->id;
            }else{//update plan
                $opPackage = $oPManager->updatePackage($paquete);
            }
            $paquete->save(false);
            return $this->redirect(['paquetes/index']);
        }
                 
    }
    public function actionEliminar($id)
    {
          if (isset(Yii::$app->session['permisos'][149])) {
            $paquete = Paquetes::findOne($id);

            $paquete->eliminado = 1;
            //$oPManager = new OpenPayManager();
            //$opPackage = $oPManager->deletePackage($paquete);

            $paquete->save(false);

            return $this->redirect(['paquetes/index']);
          }
    }
    public function actionEditar($id)
    {
          if (isset(Yii::$app->session['permisos'][149])) {
            $paquete = Paquetes::findOne($id);
            return $this->render('paqueteform', ['paquete' => $paquete]);
        }
    }
        
}


