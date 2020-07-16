<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\Articulos;

/**
 s BlogController implements the CRUD actions for Canvas model.
 */

class BlogController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index', 'nuevo', 'editar', 'eliminar'],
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
          if (isset(Yii::$app->session['permisos'][33])) {
            $modeloArticulos = Articulos::find()->where('eliminado = 0')->orderBY(['id' => SORT_ASC]);
            $articulosDataProvider = new ActiveDataProvider([
                'query' => $modeloArticulos,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('index', [
                'articulosDataProvider' => $articulosDataProvider,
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

    public function actionNuevo()
    {
        try {
          if (isset(Yii::$app->session['permisos'][36])) {

            if(isset($_POST['guardar'])){
                $articulo = new Articulos();
                $articulo->titulo = $_POST['titulo'];
                $articulo->previa = $_POST['previa'];
                $articulo->contenido = $_POST['contenido'];
                $articulo->fecha = date('Y-m-d');
                $articulo->eliminado = 0;

                $articulo->save(false);

                return $this->redirect(['blog/index']);
            }

            return $this->render('nuevo');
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
          if (isset(Yii::$app->session['permisos'][37])) {
            $articulo = Articulos::findOne($id);

            if(isset($_POST['guardar'])){
                $articulo->titulo = $_POST['titulo'];
                $articulo->contenido = $_POST['contenido'];
                $articulo->eliminado = 0;

                $articulo->save(false);

                return $this->redirect(['blog/index']);
            }

            return $this->render('editar', [
                'articulo' => $articulo,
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
          if (isset(Yii::$app->session['permisos'][38])) {
            $pregunta = Articulos::findOne($id);
            $pregunta->eliminado = 1;
            $pregunta->save(false);

            return $this->redirect(['blog/index']);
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
