<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasMotor;
use common\models\PreguntasMotor;
use common\models\IndicadoresMotor;

/**
 * MotorController implements the CRUD actions for Motor model.
 */

class MotorController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'areas', 'nueva', 'editar', 'eliminar', 'indicadores', 'nuevo-indicador', 'editar-indicador', 'eliminar-indicador', 'preguntas', 'editar-pregunta'],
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
          if (isset(Yii::$app->session['permisos'][83])) {
            $seccion_hiker = SeccionesHiker::findOne('10');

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
          if (isset(Yii::$app->session['permisos'][84])) {
            $seccion_hiker = SeccionesHiker::findOne('10');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['motor/index']);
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
          if (isset(Yii::$app->session['permisos'][85])) {
            $modeloAreas = AreasMotor::find()->where('eliminado = 0');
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

    public function actionNueva()
    {
        try {
          if (isset(Yii::$app->session['permisos'][86])) {
            if(isset($_POST['guardar'])){
                $area = new AreasMotor();
                $area->nombre = $_POST['nombre'];
                $area->save(false);

                return $this->redirect(['motor/areas']);
            }

            return $this->render('nueva');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][91])) {
            $area = AreasMotor::findOne($id);

            if(isset($_POST['guardar'])){
                $area->nombre = $_POST['nombre'];
                $area->save(false);

                return $this->redirect(['motor/areas']);
            }

            return $this->render('editar', [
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

    public function actionEliminar($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][92])) {
            $area = AreasMotor::findOne($id);
            $area->eliminado = 1;
            $area->save(false);

            return $this->redirect(['motor/areas']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionIndicadores($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][87])) {
            $area = AreasMotor::findOne($id);
            $modeloIndicadores = IndicadoresMotor::find()->where('id_area = '.$id.' AND eliminado = 0');
            $indicadoresDataProvider = new ActiveDataProvider([
                'query' => $modeloIndicadores,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('indicadores', [
                'area' => $area,
                'indicadoresDataProvider' => $indicadoresDataProvider,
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

    public function actionNuevoIndicador($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][88])) {
            $area = AreasMotor::findOne($id);

            if(isset($_POST['guardar'])){
                $indicador = new IndicadoresMotor();
                $indicador->id_area = $_POST['id_area'];
                $indicador->nombre = $_POST['nombre'];
                $indicador->save(false);

                return $this->redirect(['motor/indicadores?id='.$indicador->id_area]);
            }

            return $this->render('nuevo_indicador', [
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

    public function actionEditarIndicador($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][89])) {
            $indicador = IndicadoresMotor::findOne($id);
            $area = AreasMotor::findOne($indicador->id_area);

            if(isset($_POST['guardar'])){
                $indicador->nombre = $_POST['nombre'];
                $indicador->save(false);

                return $this->redirect(['motor/indicadores?id='.$indicador->id_area]);
            }

            return $this->render('editar_indicador', [
                'area' => $area,
                'indicador' => $indicador,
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

    public function actionEliminarIndicador($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][90])) {
            $indicador = IndicadoresMotor::findOne($id);
            $indicador->eliminado = 1;
            $indicador->save(false);

            return $this->redirect(['motor/indicadores?id='.$indicador->id_area]);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionPreguntas()
    {
        try {
          if (isset(Yii::$app->session['permisos'][93])) {
            $modeloPreguntas = PreguntasMotor::find()->where('eliminado = 0');
            $preguntasDataProvider = new ActiveDataProvider([
                'query' => $modeloPreguntas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('preguntas', [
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

    public function actionEditarPregunta($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][94])) { 
            $pregunta = PreguntasMotor::findOne($id);

            if(isset($_POST['guardar'])){
                $pregunta->pregunta = $_POST['pregunta'];
                $pregunta->instrucciones = $_POST['instrucciones'];
                $pregunta->save(false);

                return $this->redirect(['motor/preguntas']);
            }

            return $this->render('editar_pregunta', [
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
}
