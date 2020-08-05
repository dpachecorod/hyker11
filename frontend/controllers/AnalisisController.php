<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasCanvas;
use common\models\SeccionesAnalisis;
use common\models\PerspectivasAnalisis;
use common\models\RespuestasAnalisis;
use common\models\RespuestasFoda;

use common\components\Validaciones;


class AnalisisController extends Controller
{
    public $enableCsrfValidation = false;

    public $layout = 'dashboard';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['instrucciones', 'panel', 'nueva-respuesta', 'editar-respuesta',
                        'eliminar-respuesta', 'obtener-respuesta', 'general', 'sig-seccion', 'reporte',
                        'reporte-general',],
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

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionInstrucciones()
    {
        $this->layout = 'dashboard_sb';
        $total = new Validaciones();

        if($total->canvas(2) <= 0){
          $seccion = SeccionesHiker::findOne('4');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['canvas/instrucciones']);
        }
    }

    public function actionPanel($seccion = '1')
    {
      $total = new Validaciones();

      if($total->canvas(2) <= 0){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $userID = \Yii::$app->user->getIdentity()->id;
        $bandera = $total->analisis(2);

        $areas = AreasCanvas::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
        $entornos = SeccionesAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
        $perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

        $entorno_1 = SeccionesAnalisis::findOne('1');
        $entorno_2 = SeccionesAnalisis::findOne('2');
        $entorno_3 = SeccionesAnalisis::findOne('3');
        $entorno_4 = SeccionesAnalisis::findOne('4');

        $modeloRespuestas0 = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$planeacion->id.' AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC]);
        $respuestas0DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas0,
            'pagination' => false,
        ]);

        $modeloRespuestas1 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 1 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
        ]);

        $modeloRespuestas2 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 2 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
        ]);

        $modeloRespuestas3 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 3 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
        ]);

        $modeloRespuestas4 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 4 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
        ]);


        return $this->render('panel', [
            'areas' => $areas,
            'entornos' => $entornos,
            'entorno_1' => $entorno_1,
            'entorno_2' => $entorno_2,
            'entorno_3' => $entorno_3,
            'entorno_4' => $entorno_4,
            'perspectivas' => $perspectivas,
            'respuestas0DataProvider' => $respuestas0DataProvider,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            'id_usuario' => $userID,
            'seccion' => $seccion,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/canvas/instrucciones']);
      }
    }

    public function actionNuevaRespuesta()
    {
        $seccion = '1';

        if(isset($_POST['guardar'])){
            $respuesta = new RespuestasAnalisis();
            $respuesta->id_planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion()->id;
            $userID = \Yii::$app->user->getIdentity()->id;
            if(isset($_POST['id_seccion'])){
                $respuesta->id_seccion = $_POST['id_seccion'];
            }else{
                $respuesta->id_seccion = $_POST['id_entorno'];
            }
            $respuesta->id_area_canvas = $_POST['id_area_canvas'];
            $respuesta->id_perspectiva = $_POST['id_perspectiva'];
            $respuesta->tipo = $_POST['id_amenaza_oportunidad'];
            $respuesta->respuesta = $_POST['respuesta'];
            $respuesta->probabilidad = $_POST['probabilidad'];
            $respuesta->impacto = $_POST['impacto'];
            $respuesta->eliminado = 0;
            $respuesta->user_id = $userID;
            $respuesta->seleccionada = 0;

            $respuesta->save(false);

            $seccion = $_POST['seccion'];
        }

        return $this->redirect(['analisis/panel', 'seccion' => $seccion]);
    }

    public function actionEditarRespuesta()
    {
        $seccion = '1';
        // echo "<pre>";
        // print_r($_POST['id_respuesta']);
        // exit();
        if(isset($_POST['guardar'])){

            $respuesta = RespuestasAnalisis::findOne($_POST['id_respuesta']);
            $respuesta->id_seccion = $_POST['id_seccion'];
            $respuesta->id_area_canvas = $_POST['id_area_canvas'];
            $respuesta->id_perspectiva = $_POST['id_perspectiva'];
            $respuesta->tipo = $_POST['id_amenaza_oportunidad'];
            $respuesta->respuesta = $_POST['respuesta'];
            $respuesta->probabilidad = $_POST['probabilidad'];
            $respuesta->impacto = $_POST['impacto'];
            $respuesta->eliminado = 0;

            if ($respuesta->save(false)) {
              $resp_foda = RespuestasFoda::find()->where('id_padre = '.$_POST['id_respuesta'].' and eliminado = 0')->one();

              if ($resp_foda) {
                $respuesta->tipo == 1 ? ($resp_foda->id_area_foda = 4) : ($resp_foda->id_area_foda = 2);
                $resp_foda->id_area_canvas = $respuesta->id_area_canvas;
                $resp_foda->id_perspectiva = $respuesta->id_perspectiva;
                $resp_foda->contenido = $respuesta->respuesta;

                $resp_foda->save();
              }
              // else {
              //   $resp_foda = new RespuestasFoda();
              //   $resp_foda->planeacion = $respuesta->planeacion;
              //   $respuesta->tipo == 1 ? ($resp_foda->id_area_foda = 4) : ($resp_foda->id_area_foda = 2);
              //   $resp_foda->id_padre = $respuesta->id;
              //   $resp_foda->id_area_canvas = $respuesta->id_area_canvas;
              //   $resp_foda->id_perspectiva = $respuesta->id_perspectiva;
              //   $resp_foda->contenido = $respuesta->respuesta;
              //   $resp_foda->eliminado = 0;
              // }
            }

            $seccion = $_POST['seccion'];
        }

        return $this->redirect(['analisis/panel', 'seccion' => $seccion]);
    }

    public function actionEliminarRespuesta($id, $seccion)
    {
        $respuesta = RespuestasAnalisis::findOne($id);
        $respuesta->eliminado = 1;

        $respuesta->save(false);

        return $this->redirect(['analisis/panel', 'seccion' => $seccion]);
    }

    public function actionObtenerRespuesta()
    {
        $respuesta = RespuestasAnalisis::findOne($_POST['id']);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'respuesta' => $respuesta,
        ];
    }

    public function actionGeneral($seccion = '1')
    {
      $total = new Validaciones();

      if($total->canvas(2) <= 0){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $bandera = $total->analisis(2);

        $areas = AreasCanvas::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
        $entornos = SeccionesAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
        $perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();

        $entorno_1 = SeccionesAnalisis::findOne('1');
        $entorno_2 = SeccionesAnalisis::findOne('2');
        $entorno_3 = SeccionesAnalisis::findOne('3');
        $entorno_4 = SeccionesAnalisis::findOne('4');

        $modeloRespuestas0 = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC]);
        $respuestas0DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas0,
            'pagination' => false,
        ]);

        $modeloRespuestas1 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
        ]);

        $modeloRespuestas2 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 2 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
        ]);

        $modeloRespuestas3 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 3 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
        ]);

        $modeloRespuestas4 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 4 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
        ]);

        if(isset($_POST['guardar'])){
          if (isset($_POST['cb'])) {
            RespuestasAnalisis::updateAll(['seleccionada' => 0], 'id_planeacion = '.$planeacion->id);

            $respuesta = RespuestasAnalisis::find()->all();

            foreach ($_POST['cb'] as $key => $value) {
              $respuesta = RespuestasAnalisis::findOne($value);
              $respuesta->seleccionada = '1';

              $respuesta->save(false);
            }
          }
        }

        return $this->render('general', [
            'areas' => $areas,
            'entornos' => $entornos,
            'entorno_1' => $entorno_1,
            'entorno_2' => $entorno_2,
            'entorno_3' => $entorno_3,
            'entorno_4' => $entorno_4,
            'perspectivas' => $perspectivas,
            'respuestas0DataProvider' => $respuestas0DataProvider,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            'seccion' => $seccion,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/canvas/instrucciones']);
      }
    }

    public function actionReporte(){
      $total = new Validaciones();

      if($total->canvas(2) <= 0){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $userID = \Yii::$app->user->getIdentity()->id;
        $bandera = $total->analisis(2);

        $areas = AreasCanvas::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
        $entornos = SeccionesAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
        $perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

        $entorno_1 = SeccionesAnalisis::findOne('1');
        $entorno_2 = SeccionesAnalisis::findOne('2');
        $entorno_3 = SeccionesAnalisis::findOne('3');
        $entorno_4 = SeccionesAnalisis::findOne('4');

        $modeloRespuestas1 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 1 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
        ]);

        $modeloRespuestas2 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 2 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
        ]);

        $modeloRespuestas3 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 3 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
        ]);

        $modeloRespuestas4 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 4 AND user_id = '.$userID.' AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
        ]);


        return $this->render('reporte', [
            'areas' => $areas,
            'entornos' => $entornos,
            'entorno_1' => $entorno_1,
            'entorno_2' => $entorno_2,
            'entorno_3' => $entorno_3,
            'entorno_4' => $entorno_4,
            'perspectivas' => $perspectivas,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            'id_usuario' => $userID,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/canvas/instrucciones']);
      }
    }

    public function actionReporteGeneral(){
      $total = new Validaciones();

      if($total->canvas(2) <= 0){
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $areas = AreasCanvas::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
          $entornos = SeccionesAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();
          $perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();

          $entorno_1 = SeccionesAnalisis::findOne('1');
          $entorno_2 = SeccionesAnalisis::findOne('2');
          $entorno_3 = SeccionesAnalisis::findOne('3');
          $entorno_4 = SeccionesAnalisis::findOne('4');

          $modeloRespuestas0 = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC]);
          $respuestas0DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas0,
            'pagination' => false,
          ]);

          $modeloRespuestas1 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 1 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
          ]);

          $modeloRespuestas2 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 2 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
          ]);

          $modeloRespuestas3 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 3 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
          ]);

          $modeloRespuestas4 = RespuestasAnalisis::find()->where('id_planeacion = '.$planeacion->id.' AND id_seccion = 4 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
          ]);

          return $this->render('reporte_general', [
            'areas' => $areas,
            'entornos' => $entornos,
            'entorno_1' => $entorno_1,
            'entorno_2' => $entorno_2,
            'entorno_3' => $entorno_3,
            'entorno_4' => $entorno_4,
            'perspectivas' => $perspectivas,
            'respuestas0DataProvider' => $respuestas0DataProvider,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            ]);
        }
      } else {
        return $this->redirect(['/canvas/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-ag'])) {
        $total = new Validaciones();
        $total->analisis(1);
      }
    }
}
