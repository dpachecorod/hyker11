<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\Usuarios;
use common\models\SeccionesDiagnostico;
use common\models\PreguntasDiagnostico;

/**
 * DiagnosticoController implements the CRUD actions for Planeacion model.
 */

class DiagnosticoController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'guardar-instrucciones', 'secciones', 'nueva-seccion', 'editar-seccion', 'eliminar-seccion', 'preguntas-seccion', 'nueva-pregunta', 'editar-pregunta', 'eliminar-pregunta'],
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
          if (isset(Yii::$app->session['permisos'][22])) {
            $seccion_hiker = SeccionesHiker::findOne('2');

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
          if (isset(Yii::$app->session['permisos'][55])) {
            $seccion_hiker = SeccionesHiker::findOne('2');
            $seccion_hiker->titulo = $_POST['titulo'];
            $seccion_hiker->instrucciones = $_POST['instrucciones'];
            $seccion_hiker->save(false);

            return $this->redirect(['diagnostico/index']);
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
          if (isset(Yii::$app->session['permisos'][23])) {
            $modeloSecciones = SeccionesDiagnostico::find()->where('eliminado = 0')->orderBY(['orden' => SORT_ASC]);
            $seccionesDataProvider = new ActiveDataProvider([
                'query' => $modeloSecciones,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('secciones', [
                'seccionesDataProvider' => $seccionesDataProvider,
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

    public function actionNuevaSeccion()
    {
        try {
          if (isset(Yii::$app->session['permisos'][24])) {
            if(isset($_POST['guardar'])){
                $total_secciones = SeccionesDiagnostico::find()->where('eliminado = 0')->count();

                $seccion = new SeccionesDiagnostico();
                $seccion->orden = $total_secciones + 1;
                $seccion->nombre = $_POST['nombre'];
                $seccion->descripcion = $_POST['descripcion'];
                $seccion->eliminado = 0;

                $seccion->save(false);

                return $this->redirect(['diagnostico/secciones']);
            }

            return $this->render('nueva_seccion');
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionEditarSeccion($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][25])) {
            $seccion = SeccionesDiagnostico::findOne($id);

            if(isset($_POST['guardar'])){
                $seccion->nombre = $_POST['nombre'];
                $seccion->descripcion = $_POST['descripcion'];
                $seccion->eliminado = 0;

                $seccion->save(false);

                return $this->redirect(['diagnostico/secciones']);
            }

            return $this->render('editar_seccion', [
                'seccion' => $seccion,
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

    public function actionEliminarSeccion($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][30])) {
            $seccion = SeccionesDiagnostico::findOne($id);
            $seccion->eliminado = 1;

            $seccion->save(false);

            return $this->redirect(['diagnostico/secciones']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    public function actionPreguntasSeccion($id)
    {
        try {
          if (isset(Yii::$app->session['permisos'][26])) {
            $seccion = SeccionesDiagnostico::findOne($id);
            $modeloPreguntas = PreguntasDiagnostico::find()->where('id_seccion = '.$id.' AND eliminado = 0')->orderBY(['orden' => SORT_ASC]);
            $preguntasDataProvider = new ActiveDataProvider([
                'query' => $modeloPreguntas,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('preguntas', [
                'seccion' => $seccion,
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
          if (isset(Yii::$app->session['permisos'][27])) {
            $seccion = SeccionesDiagnostico::findOne($id);

            if(isset($_POST['guardar'])){

                $total_preguntas = PreguntasDiagnostico::find()->where('id_seccion = '.$_POST['id_seccion'].' AND eliminado = 0')->count();

                $pregunta = new PreguntasDiagnostico();
                $pregunta->id_seccion = $_POST['id_seccion'];
                $pregunta->orden = $total_preguntas + 1;
                $pregunta->insignia = isset($_POST['insignia']) ? '1' : '0';
                $pregunta->descripcion = $_POST['descripcion'];
                $pregunta->favorable = $_POST['favorable'];
                $pregunta->desfavorable = $_POST['desfavorable'];
                $pregunta->eliminado = 0;

                $pregunta->save(false);

                return $this->redirect(['diagnostico/preguntas-seccion', 'id' => $_POST['id_seccion']]);
            }

            return $this->render('nueva_pregunta', [
                'seccion' => $seccion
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
          if (isset(Yii::$app->session['permisos'][28])) {
            $pregunta = PreguntasDiagnostico::findOne($id);
            $seccion = SeccionesDiagnostico::findOne($pregunta->id_seccion);

            if(isset($_POST['guardar'])){
                $pregunta->insignia = isset($_POST['insignia']) ? '1' : '0';
                $pregunta->descripcion = $_POST['descripcion'];
                $pregunta->favorable = $_POST['favorable'];
                $pregunta->desfavorable = $_POST['desfavorable'];
                $pregunta->eliminado = 0;

                $pregunta->save(false);

                return $this->redirect(['diagnostico/preguntas-seccion', 'id' => $seccion->id]);
            }

            return $this->render('editar_pregunta', [
                'seccion' => $seccion,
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
          if (isset(Yii::$app->session['permisos'][29])) {
            $pregunta = PreguntasDiagnostico::findOne($id);
            $pregunta->eliminado = 1;
            $pregunta->save(false);

            return $this->redirect(['diagnostico/preguntas-seccion', 'id' => $pregunta->id_seccion]);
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
