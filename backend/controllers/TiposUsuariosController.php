<?php

namespace backend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\TiposUsuarios;
use common\models\Permisos;
use common\models\Funciones;

/**
 * TiposUsuariosController implements the CRUD actions for TiposUsuarios model.
 */

class TiposUsuariosController extends Controller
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
          if (isset(Yii::$app->session['permisos'][15])) {
            $modeloTiposUsuarios = TiposUsuarios::find()->where('eliminado = 0')->orderBY(['nombre' => SORT_ASC]);
            $tiposUsuariosDataProvider = new ActiveDataProvider([
                'query' => $modeloTiposUsuarios,
                'pagination' => [
                    'pageSize' => 100,
                ],
            ]);

            return $this->render('index', [
                'tiposUsuariosDataProvider' => $tiposUsuariosDataProvider,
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
          if (isset(Yii::$app->session['permisos'][16])) {
            if(isset($_POST['guardar'])){
                $tipo = new TiposUsuarios();
                $tipo->nombre = $_POST['nombre'];
                $tipo->eliminado = 0;

                if($tipo->save(false)){
                    foreach ($_POST['funciones'] as $id_funcion) {
                        $permiso = new Permisos();
                        $permiso->id_tipo_usuario = $tipo->id;
                        $permiso->id_funcion = $id_funcion;
                        $permiso->eliminado = 0;
                        $permiso->save(false);
                    }
                }

                return $this->redirect(['index']);
            }

            $funciones = Funciones::find()->where('id_padre = 0 AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
            $json = $this->getFunctions($funciones);

            return $this->render('nuevo', [
                'funciones' => $funciones,
                'json' => $json,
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

    public function actionEditar($id){

        try {
          if (isset(Yii::$app->session['permisos'][17])) {
            $tipo = TiposUsuarios::findOne($id);

            if(isset($_POST['guardar'])){
                $tipo->nombre = $_POST['nombre'];
                $tipo->eliminado = 0;

                if($tipo->save(false)){
                    Permisos::updateAll(['eliminado' => 1], 'id_tipo_usuario = '.$id.' AND eliminado = 0');
                    foreach ($_POST['funciones'] as $id_funcion) {
                        $permiso_existente = Permisos::find()->where('id_tipo_usuario = '.$id.' AND id_funcion = '.$id_funcion)->one();
                        if($permiso_existente){
                            $permiso = $permiso_existente;
                        }else{
                            $permiso = new Permisos();
                        }
                        $permiso->id_tipo_usuario = $tipo->id;
                        $permiso->id_funcion = $id_funcion;
                        $permiso->eliminado = 0;
                        $permiso->save(false);
                    }
                }

                $funciones = Funciones::find()->where('id_padre = 0 AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();


                return $this->redirect(['tipos-usuarios/index']);
            }

            $funciones = Funciones::find()->where('id_padre = 0 AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
            $json = $this->getFunctions($funciones);

            return $this->render('editar', [
                'tipo' => $tipo,
                'funciones' => $funciones,
                'json' => $json,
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
          if (isset(Yii::$app->session['permisos'][18])) { 
            $tipo = TiposUsuarios::findOne($id);

            $tipo->eliminado = 1;
            $tipo->save(false);

            return $this->redirect(['tipos-usuarios/index']);
          }


        } catch (\Exception $exception) {
            if ($exception !== null) {
                $message = $exception->getMessage();
                $flag = 1;

                return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
            }
        }
    }

    protected function getFunctions($funciones){
      try {

        $fh = array();
        foreach ($funciones as $funcion) {
          $fh[$funcion->id] = array();
          $f2 = Funciones::find()->where('id_padre = '.$funcion->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
          foreach ($f2 as $ff2) {
            $fh[$funcion->id][$ff2->id] = array();
            $f3 = Funciones::find()->where('id_padre = '.$ff2->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
            foreach ($f3 as $ff3) {
              $fh[$funcion->id][$ff2->id][$ff3->id] = array();
              $f4 = Funciones::find()->where('id_padre = '.$ff3->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
              foreach ($f4 as $ff4) {
                $fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id] = array();
                $f5 = Funciones::find()->where('id_padre = '.$ff4->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
                foreach ($f5 as $ff5) {
                  $fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id] = array();
                  $f6 = Funciones::find()->where('id_padre = '.$ff5->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
                  foreach ($f6 as $ff6) {
                    $fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id][$ff6->id] = array();
                    $f7 = Funciones::find()->where('id_padre = '.$ff6->id.' AND eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
                    foreach ($f7 as $ff7) {
                      $fh[$funcion->id][$ff2->id][$ff3->id][$ff4->id][$ff5->id][$ff6->id][$ff7->id] = $ff7->id;

                    }
                  }
                }
              }
            }
          }
        }

        $json = json_encode($fh);

        return $json;

      } catch (\Exception $exception) {
          if ($exception !== null) {
              $message = $exception->getMessage();
              $flag = 1;

              return $this->render('../site/error', ['exception' => $exception, 'statusCode' => $statusCode, 'name' => $name, 'message' => $message, 'flag' => $flag]);
          }
      }
    }
}
