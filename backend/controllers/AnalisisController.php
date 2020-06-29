<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\PerspectivasAnalisis;
use common\models\SeccionesAnalisis;

/**
 * AnalisisController implements the CRUD actions for Canvas model.
 */

class AnalisisController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'secciones', 'perspectivas', 'nueva-perspectiva', 'editar-perspectiva', 'eliminar-perspectiva'],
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
          if (isset(Yii::$app->session['permisos'][41])) {
            $seccion_hiker = SeccionesHiker::findOne('4');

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
          if (isset(Yii::$app->session['permisos'][58])) {
            $seccion_hiker = SeccionesHiker::findOne('4');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['analisis/index']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionSecciones()
    {
        try {
          if (isset(Yii::$app->session['permisos'][42])) {
            $entorno_1 = SeccionesAnalisis::findOne('1');
            $entorno_2 = SeccionesAnalisis::findOne('2');
            $entorno_3 = SeccionesAnalisis::findOne('3');
            $entorno_4 = SeccionesAnalisis::findOne('4');

            if(isset($_POST['guardar'])){
                $entorno_1->preguntas = $_POST['preguntas'][1];
                $entorno_1->instrucciones = $_POST['instrucciones'][1];
                $entorno_1->save(false);

                $entorno_2->preguntas = $_POST['preguntas'][2];
                $entorno_2->instrucciones = $_POST['instrucciones'][2];
                $entorno_2->save(false);

                $entorno_3->preguntas = $_POST['preguntas'][3];
                $entorno_3->instrucciones = $_POST['instrucciones'][3];
                $entorno_3->save(false);

                $entorno_4->preguntas = $_POST['preguntas'][4];
                $entorno_4->instrucciones = $_POST['instrucciones'][4];
                $entorno_4->save(false);
            }

            return $this->render('secciones', [
                'entorno_1' => $entorno_1,
                'entorno_2' => $entorno_2,
                'entorno_3' => $entorno_3,
                'entorno_4' => $entorno_4,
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

    public function actionPerspectivas()
    {
        try {
          if (isset(Yii::$app->session['permisos'][44])) {
            $modeloPerspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC]);
            $perspectivasDataProvider = new ActiveDataProvider([
                'query' => $modeloPerspectivas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('perspectivas', [
                'perspectivasDataProvider' => $perspectivasDataProvider,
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

    public function actionNuevaPerspectiva()
    {
        try {
          if (isset(Yii::$app->session['permisos'][45])) {
            if(isset($_POST['guardar'])){
                $perspectiva = new PerspectivasAnalisis();
                $perspectiva->nombre = $_POST['nombre'];
                $perspectiva->eliminado = 0;

                $perspectiva->save(false);

                return $this->redirect(['analisis/perspectivas']);
            }

            return $this->render('nueva_perspectiva');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarPerspectiva($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][46])) {
            $perspectiva = PerspectivasAnalisis::findOne($id);

            if(isset($_POST['guardar'])){
                $perspectiva->nombre = $_POST['nombre'];
                $perspectiva->eliminado = 0;

                $perspectiva->save(false);

                return $this->redirect(['analisis/perspectivas']);
            }

            return $this->render('editar_perspectiva', [
                'perspectiva' => $perspectiva,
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

    public function actionEliminarPerspectiva($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][47])) {
            $perspectiva = PerspectivasAnalisis::findOne($id);
            $perspectiva->eliminado = 1;

            $perspectiva->save(false);

            return $this->redirect(['analisis/perspectivas']);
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
