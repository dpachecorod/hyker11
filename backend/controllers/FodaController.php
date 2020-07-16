<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ConfiguracionFoda;
use common\models\ParametrosFoda;
use common\models\AreasFoda;
use common\models\Sectores;

/**
 * FodaController implements the CRUD actions for Canvas model.
 */

class FodaController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'funcionamiento', 'obtener-configuracion', 'obtener-area', 'obtener-sector', 'guardar-parametros', 'guardar-configuracion', 'guardar-area', 'guardar-sector'],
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
          if (isset(Yii::$app->session['permisos'][49])) {
            $seccion_hiker = SeccionesHiker::findOne('5');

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
          if (isset(Yii::$app->session['permisos'][59])) {
            $seccion_hiker = SeccionesHiker::findOne('5');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['foda/index']);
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
          if (isset(Yii::$app->session['permisos'][50])) {
            $parametros_foda = ParametrosFoda::findOne('1');

            $configuracion_foda = ConfiguracionFoda::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $configuracionDataProvider = new ActiveDataProvider([
                'query' => $configuracion_foda,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            $areas_foda = AreasFoda::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $areasDataProvider = new ActiveDataProvider([
                'query' => $areas_foda,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            $sectores = Sectores::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $sectoresDataProvider = new ActiveDataProvider([
                'query' => $sectores,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('funcionamiento', [
                'parametros_foda' => $parametros_foda,
                'configuracionDataProvider' => $configuracionDataProvider,
                'areasDataProvider' => $areasDataProvider,
                'sectoresDataProvider' => $sectoresDataProvider,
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

    public function actionObtenerConfiguracion(){

        try {
          $configuracion = ConfiguracionFoda::findOne($_POST['id']);

          \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

          return [
              'configuracion' => $configuracion
          ];


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionObtenerArea(){

        try {
          $area = AreasFoda::findOne($_POST['id']);

          \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

          return [
              'area' => $area
          ];


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionObtenerSector(){

        try {
          $sector = Sectores::findOne($_POST['id']);

          \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

          return [
              'sector' => $sector
          ];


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
          if (isset(Yii::$app->session['permisos'][60])) {
            $parametros = ParametrosFoda::findOne('1');
            $parametros->min_riesgo = $_POST['min_riesgo'];
            $parametros->save(false);

            return $this->redirect(['foda/funcionamiento']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionGuardarConfiguracion(){

        try {
          if (isset(Yii::$app->session['permisos'][51])) {
            $configuracion = ConfiguracionFoda::findOne($_POST['id']);
            $configuracion->min_f = $_POST['min_f'];
            $configuracion->max_f = $_POST['max_f'];
            $configuracion->min_d = $_POST['min_d'];
            $configuracion->max_d = $_POST['max_d'];
            $configuracion->save(false);

            return $this->redirect(['foda/funcionamiento']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionGuardarArea(){

        try {
          if (isset(Yii::$app->session['permisos'][52])) {
            $area = AreasFoda::findOne($_POST['id']);
            $area->icono = $_POST['icono'];
            $area->color = $_POST['color'];
            $area->explicacion_1 = $_POST['explicacion_1'];
            $area->explicacion_2 = $_POST['explicacion_2'];
            $area->save(false);

            return $this->redirect(['foda/funcionamiento']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionGuardarSector(){

        try {
          if (isset(Yii::$app->session['permisos'][53])) { 
            $sector = Sectores::findOne($_POST['id']);
            $sector->ingresos = $_POST['ingresos'];
            $sector->trabajadores = $_POST['trabajadores'];
            $sector->diagnostico = $_POST['diagnostico'];
            $sector->mi_min = $_POST['mi_min'];
            $sector->mi_max = $_POST['mi_max'];
            $sector->pe_min = $_POST['pe_min'];
            $sector->pe_max = $_POST['pe_max'];
            $sector->me_min = $_POST['me_min'];
            $sector->me_max = $_POST['me_max'];
            $sector->save(false);

            return $this->redirect(['foda/funcionamiento']);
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
