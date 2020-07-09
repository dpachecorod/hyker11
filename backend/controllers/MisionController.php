<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ParametrosMision;

/**
 * MisionController implements the CRUD actions for Mision model.
 */

class MisionController extends Controller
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
          if (isset(Yii::$app->session['permisos'][68])) {
            $seccion_hiker = SeccionesHiker::findOne('7');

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
          if (isset(Yii::$app->session['permisos'][69])) {
            $seccion_hiker = SeccionesHiker::findOne('7');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['mision/index']);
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
          if (isset(Yii::$app->session['permisos'][70])) {
            $parametros_mision = ParametrosMision::findOne('1');

            return $this->render('funcionamiento', [
                'parametros_mision' => $parametros_mision,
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

    public function actionGuardarParametros(){

        try {
          if (isset(Yii::$app->session['permisos'][71])) {
            $parametros = ParametrosMision::findOne('1');
            $parametros->pregunta_1 = $_POST['pregunta_1'];
            $parametros->pregunta_2 = $_POST['pregunta_2'];
            $parametros->pregunta_3 = $_POST['pregunta_3'];
            $parametros->pregunta_4 = $_POST['pregunta_4'];
            $parametros->instrucciones_mision = $_POST['instrucciones_mision'];
            $parametros->preguntas_mision = $_POST['preguntas_mision'];
            $parametros->instrucciones_proposito = $_POST['instrucciones_proposito'];
            $parametros->preguntas_proposito = $_POST['preguntas_proposito'];
            $parametros->save(false);

            return $this->redirect(['mision/funcionamiento']);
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
