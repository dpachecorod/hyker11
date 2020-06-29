<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasCompetencias;

/**
 * CompetenciasController implements the CRUD actions for Competencias model.
 */

class CompetenciasController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'funcionamiento', 'editar-area', 'eliminar-area'],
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
          if (isset(Yii::$app->session['permisos'][62])) {
            $seccion_hiker = SeccionesHiker::findOne('6');

            return $this->render('index', [
                'seccion_hiker' => $seccion_hiker,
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

    public function actionGuardarInstrucciones()
    {
        try {
          if (isset(Yii::$app->session['permisos'][63])) {
            $seccion_hiker = SeccionesHiker::findOne('6');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['competencias/index']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionFuncionamiento()
    {
        try {
          if (isset(Yii::$app->session['permisos'][64])) {
            $modeloAreas = AreasCompetencias::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $areasDataProvider = new ActiveDataProvider([
                'query' => $modeloAreas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('funcionamiento', [
                'areasDataProvider' => $areasDataProvider,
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

    public function actionEditarArea($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][65])) {
            $area = AreasCompetencias::findOne($id);

            if(isset($_POST['guardar'])){
                $area->nombre = $_POST['nombre'];
                $area->descripcion = $_POST['descripcion'];
                $area->eliminado = 0;

                $area->save(false);

                return $this->redirect(['competencias/funcionamiento']);
            }

            return $this->render('editar_area', [
                'area' => $area,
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

    public function actionEliminarArea($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][66])) { 
            $area = AreasCompetencias::findOne($id);
            $area->eliminado = 1;

            $area->save(false);

            return $this->redirect(['competencias/funcionamiento']);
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
