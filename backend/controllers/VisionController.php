<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ParametrosVision;

/**
 * VisionController implements the CRUD actions for Vision model.
 */

class VisionController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'funcionamiento', 'guardar-parametros'],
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
          if (isset(Yii::$app->session['permisos'][73])) {
            $seccion_hiker = SeccionesHiker::findOne('8');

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
          if (isset(Yii::$app->session['permisos'][74])) {
            $seccion_hiker = SeccionesHiker::findOne('8');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['vision/index']);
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
          if (isset(Yii::$app->session['permisos'][75])) { }
          $parametros_vision = ParametrosVision::findOne('1');

          return $this->render('funcionamiento', [
              'parametros_vision' => $parametros_vision,
          ]);

        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionGuardarParametros(){

        try {
          if (isset(Yii::$app->session['permisos'][76])) { 
            $parametros = ParametrosVision::findOne('1');
            $parametros->pregunta_1 = $_POST['pregunta_1'];
            $parametros->instrucciones_1 = $_POST['instrucciones_1'];
            $parametros->pregunta_2 = $_POST['pregunta_2'];
            $parametros->instrucciones_2 = $_POST['instrucciones_2'];
            $parametros->pregunta_3 = $_POST['pregunta_3'];
            $parametros->instrucciones_3 = $_POST['instrucciones_3'];
            $parametros->pregunta_4 = $_POST['pregunta_4'];
            $parametros->instrucciones_4 = $_POST['instrucciones_4'];
            $parametros->pregunta_5 = $_POST['pregunta_5'];
            $parametros->instrucciones_5 = $_POST['instrucciones_5'];
            $parametros->pregunta_6 = $_POST['pregunta_6'];
            $parametros->instrucciones_6 = $_POST['instrucciones_6'];
            $parametros->pregunta_7 = $_POST['pregunta_7'];
            $parametros->instrucciones_7 = $_POST['instrucciones_7'];
            $parametros->pregunta_8 = $_POST['pregunta_8'];
            $parametros->instrucciones_8 = $_POST['instrucciones_8'];
            $parametros->save(false);

            return $this->redirect(['vision/funcionamiento']);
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
