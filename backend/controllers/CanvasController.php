<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasCanvas;
use common\models\PreguntasCanvas;

/**
 * CanvasController implements the CRUD actions for Canvas model.
 */

class CanvasController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'areas', 'editar-area', 'eliminar-area', 'preguntas-area', 'nueva-pregunta', 'editar-pregunta', 'eliminar-pregunta'],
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
        if (isset(Yii::$app->session['permisos'][32])) {
          $seccion_hiker = SeccionesHiker::findOne('3');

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
          if (isset(Yii::$app->session['permisos'][56])) {
            $seccion_hiker = SeccionesHiker::findOne('3');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['canvas/index']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionAreas()
    {
        try {
          if (isset(Yii::$app->session['permisos'][33])) {
            $modeloAreas = AreasCanvas::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $areasDataProvider = new ActiveDataProvider([
                'query' => $modeloAreas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('areas', [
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
          if (isset(Yii::$app->session['permisos'][34])) {
            $area = AreasCanvas::findOne($id);

            if(isset($_POST['guardar'])){
                $area->nombre = $_POST['nombre'];
                $area->pregunta_fija = $_POST['pregunta_fija'];
                $area->explicacion = $_POST['explicacion'];
                $area->eliminado = 0;

                $area->save(false);

                return $this->redirect(['canvas/areas']);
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
          if (isset(Yii::$app->session['permisos'][39])) {
            $area = AreasCanvas::findOne($id);
            $area->eliminado = 1;

            $area->save(false);

            return $this->redirect(['canvas/areas']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionPreguntasArea($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][35])) {
            $area = AreasCanvas::findOne($id);
            $modeloPreguntas = PreguntasCanvas::find()->where('id_area = '.$id.' AND eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $preguntasDataProvider = new ActiveDataProvider([
                'query' => $modeloPreguntas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('preguntas', [
                'area' => $area,
                'preguntasDataProvider' => $preguntasDataProvider,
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

    public function actionNuevaPregunta($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][36])) {
            $area = AreasCanvas::findOne($id);

            if(isset($_POST['guardar'])){
                $pregunta = new PreguntasCanvas();
                $pregunta->id_area = $_POST['id_area'];
                $pregunta->pregunta = $_POST['pregunta'];
                $pregunta->eliminado = 0;

                $pregunta->save(false);

                return $this->redirect(['canvas/preguntas-area', 'id' => $_POST['id_area']]);
            }

            return $this->render('nueva_pregunta', [
                'area' => $area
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

    public function actionEditarPregunta($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][37])) {
            $pregunta = PreguntasCanvas::findOne($id);
            $area = AreasCanvas::findOne($pregunta->id_area);

            if(isset($_POST['guardar'])){
                $pregunta->pregunta = $_POST['pregunta'];
                $pregunta->eliminado = 0;

                $pregunta->save(false);

                return $this->redirect(['canvas/preguntas-area', 'id' => $area->id]);
            }

            return $this->render('editar_pregunta', [
                'area' => $area,
                'pregunta' => $pregunta,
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

    public function actionEliminarPregunta($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][38])) {
            $pregunta = PreguntasCanvas::findOne($id);
            $pregunta->eliminado = 1;
            $pregunta->save(false);

            return $this->redirect(['canvas/preguntas-area', 'id' => $pregunta->id_area]);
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
