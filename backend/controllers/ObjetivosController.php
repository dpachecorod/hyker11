<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\ObjetivosPermitidos;
use common\models\PerspectivasTipoEmpresa;

/**
 * ObjetivosController implements the CRUD actions for Objetivos model.
 */

class ObjetivosController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'funcionamiento'],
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
          if (isset(Yii::$app->session['permisos'][106])) {
            $seccion_hiker = SeccionesHiker::findOne('12');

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
          if (isset(Yii::$app->session['permisos'][107])) {
            $seccion_hiker = SeccionesHiker::findOne('12');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['objetivos/index']);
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
          if (isset(Yii::$app->session['permisos'][108])) { 
            if(isset($_POST['guardar'])){
                $objetivos = ObjetivosPermitidos::findOne('1');
                $objetivos->micro_n = $_POST['micro_n'];
                $objetivos->peque_n = $_POST['peque_n'];
                $objetivos->media_n = $_POST['media_n'];
                $objetivos->micro_t = $_POST['micro_t'];
                $objetivos->peque_t = $_POST['peque_t'];
                $objetivos->media_t = $_POST['media_t'];
                $objetivos->save(false);
            }

            if(isset($_POST['guardar_2'])){
                foreach ($_POST['perspectiva_sin'] as $orden => $id_involucrado) {
                    $opcion_perspectiva_sin = PerspectivasTipoEmpresa::findOne($id_involucrado);
                    $opcion_perspectiva_sin->orden = $orden + 1;
                    $opcion_perspectiva_sin->save(false);
                }

                foreach ($_POST['perspectiva_con'] as $orden => $id_involucrado) {
                    $opcion_perspectiva_con = PerspectivasTipoEmpresa::findOne($id_involucrado);
                    $opcion_perspectiva_con->orden = $orden + 1;
                    $opcion_perspectiva_con->save(false);
                }
            }

            $objetivos = ObjetivosPermitidos::findOne('1');
            $opciones_perspectivas_sin = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = 1 AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
            $opciones_perspectivas_con = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = 2 AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();

            return $this->render('funcionamiento', [
                'objetivos' => $objetivos,
                'opciones_perspectivas_sin' => $opciones_perspectivas_sin,
                'opciones_perspectivas_con' => $opciones_perspectivas_con,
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
}
