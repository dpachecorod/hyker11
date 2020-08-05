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
use common\models\AvisosCanvas;
use common\models\PreguntasCanvas;
use common\models\RespuestasCanvas;
use common\models\RespuestasCanvasFuturo;

use common\components\Validaciones;


class CanvasController extends Controller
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
                        'actions' => ['instrucciones', 'lienzo', 'editar-respuestas', 'obtener-aviso', 'obtener-respuestas',
                        'obtener-mixto', 'general', 'obtener-preg-resp', 'reporte', 'reporte-general'],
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
       if($total->diagEmp(2) <= 0){
         $seccion = SeccionesHiker::findOne('3');

         return $this->render('instrucciones', [
             'seccion' => $seccion,
         ]);
       } else {
         return $this->redirect(['diagnostico/instrucciones']);
       }

    }

    public function actionLienzo()
    {
      $respuestas2 = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->all();

      $total = new Validaciones();
      if($total->diagEmp(2) <= 0){
        $bandera = $total->canvas(2);
        $usuario = \Yii::$app->user->getIdentity();

          if(isset($_POST['guardar'])){
              return $this->redirect(['canvas/resultado', 'id' => $canvas->id]);
          }

          $area_1 = AreasCanvas::findOne('1');
          $area_2 = AreasCanvas::findOne('2');
          $area_3 = AreasCanvas::findOne('3');
          $area_4 = AreasCanvas::findOne('4');
          $area_5 = AreasCanvas::findOne('5');
          $area_6 = AreasCanvas::findOne('6');
          $area_7 = AreasCanvas::findOne('7');
          $area_8 = AreasCanvas::findOne('8');
          $area_9 = AreasCanvas::findOne('9');

          return $this->render('lienzo', [
              'area_1' => $area_1,
              'area_2' => $area_2,
              'area_3' => $area_3,
              'area_4' => $area_4,
              'area_5' => $area_5,
              'area_6' => $area_6,
              'area_7' => $area_7,
              'area_8' => $area_8,
              'area_9' => $area_9,
              'bandera' => $bandera,
              'tipo_usuario' => $usuario->id_tipo_cliente,
          ]);
      } else {
        return $this->redirect(['diagnostico/instrucciones']);
      }
    }

    public function actionEditarRespuestas()
    {
        if(isset($_POST['guardar'])){

            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            RespuestasCanvas::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND id_area = '.$_POST['id_area_editar']);
            // RespuestasCanvasFuturo::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_area = '.$_POST['id_area_editar'].' AND id_canvas != 0');

            if(isset($_POST['respuesta'])){
                foreach ($_POST['respuesta'] as $key_respuesta => $respuesta) {
                    $id_canvas = 0;

                    $respuesta_existente = RespuestasCanvas::find()->where('id = '.$_POST['id_respuesta'][$key_respuesta].'  AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND id_planeacion = '.$planeacion->id.' AND id_area = '.$_POST['id_area_editar'])->one();
                    if($respuesta_existente){
                        $respuesta_existente->respuesta = $respuesta;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->save(false);

                        $id_canvas = $respuesta_existente->id;
                    }else{
                        $respuesta_existente = new RespuestasCanvas();
                        $respuesta_existente->id_planeacion = $planeacion->id;
                        $respuesta_existente->id_usuario = \Yii::$app->user->getIdentity()->id;
                        $respuesta_existente->id_area = $_POST['id_area_editar'];
                        $respuesta_existente->respuesta = $respuesta;
                        $respuesta_existente->seleccionada = 0;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->save(false);

                        $id_canvas = $respuesta_existente->id;
                    }


                }
            }
        }

        return $this->redirect(['canvas/lienzo']);
    }

    public function actionObtenerAviso()
    {
        $area = AreasCanvas::findOne($_POST['id_area']);

        $bandera_aviso = '0';
        $aviso = AvisosCanvas::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
        if($aviso)
            $bandera_aviso = $aviso->ocultar;

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
        ];
    }

    public function actionObtenerRespuestas()
    {
        $area = AreasCanvas::findOne($_POST['id_area']);

        $bandera_aviso = '0';
        $aviso = AvisosCanvas::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
        if(!$aviso){
            $aviso = new AvisosCanvas();
            $aviso->id_area = $_POST['id_area'];
            $aviso->id_planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion()->id;
        }
        $aviso->ocultar = $_POST['ocultar_aviso'];
        $aviso->save(false);
        $bandera_aviso = $aviso->ocultar;

        $preguntas = PreguntasCanvas::find()->where('id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();
        $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
            'preguntas' => $preguntas,
            'respuestas' => $respuestas,
        ];
    }

    public function actionObtenerMixto()
    {
        $contenido = array();

        if($_POST['tipo'] == '1'){
            $preguntas = PreguntasCanvas::find()->where('id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();
            foreach ($preguntas as $pregunta) {
                $contenido[] = array('contenido' => $pregunta->pregunta);
            }
        }else{
            $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();
            foreach ($respuestas as $respuesta) {
                $contenido[] = array('contenido' => $respuesta->respuesta);
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'filas' => $contenido,
        ];
    }

    public function actionGeneral()
    {
      $total = new Validaciones();
      if($total->diagEmp(2) <= 0){
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if(isset($_POST['guardar'])){
            if ($tipo_usuario == 1) {
                RespuestasCanvas::updateAll(['seleccionada' => 0], 'id_planeacion = '.$planeacion->id);
                // RespuestasCanvasFuturo::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_canvas != 0');
                if(isset($_POST['elementos'])){
                    foreach ($_POST['elementos'] as $id_area => $elementos) {
                        foreach ($elementos as $hey_elemento => $id_respuesta) {

                            $respuesta = RespuestasCanvas::find()->where('id = '.$id_respuesta.' AND eliminado = 0')->one();
                            if($respuesta){
                                $respuesta->seleccionada = '1';
                                $respuesta->save(false);
                                // echo "<pre>";
                                // print_r($respuesta);
                                // exit();

                                // Como criterio de pre-selección, se le asigna "eliminado = 2", de esta forma
                                // sólo se mostrarán en el modal de "Canvas-futuro/lienzo", al ser seleccionada
                                // a "eliminado = 0"
                                $respuesta_cf = RespuestasCanvasFuturo::find()->where('id_canvas = '.$respuesta->id.' AND id_planeacion = '.$planeacion->id.' AND id_area = '.$respuesta->id_area)->one();
                                if($respuesta_cf){
                                    $respuesta_cf->respuesta = $respuesta->respuesta;
                                    // $respuesta_cf->eliminado = 2;
                                    $respuesta_cf->save(false);
                                }else{
                                  // echo "<pre>";
                                  // print_r('IF '.$id_canvas);
                                  // exit();
                                    $respuesta_cf = new RespuestasCanvasFuturo();
                                    $respuesta_cf->id_canvas = $respuesta->id;
                                    $respuesta_cf->id_planeacion = $planeacion->id;
                                    $respuesta_cf->id_area = $respuesta->id_area;
                                    $respuesta_cf->respuesta = $respuesta->respuesta;
                                    $respuesta_cf->eliminado = 2;
                                    $respuesta_cf->seleccionada = 0;
                                    $respuesta_cf->id_usuario = \Yii::$app->user->getIdentity()->id;
                                    $respuesta_cf->save(false);
                                }
                            }



                        }
                    }
                }
            }
        }

        $bandera = $total->canvas(2);
        $area_1 = AreasCanvas::findOne('1');
        $area_2 = AreasCanvas::findOne('2');
        $area_3 = AreasCanvas::findOne('3');
        $area_4 = AreasCanvas::findOne('4');
        $area_5 = AreasCanvas::findOne('5');
        $area_6 = AreasCanvas::findOne('6');
        $area_7 = AreasCanvas::findOne('7');
        $area_8 = AreasCanvas::findOne('8');
        $area_9 = AreasCanvas::findOne('9');

        return $this->render('general', [
            'area_1' => $area_1,
            'area_2' => $area_2,
            'area_3' => $area_3,
            'area_4' => $area_4,
            'area_5' => $area_5,
            'area_6' => $area_6,
            'area_7' => $area_7,
            'area_8' => $area_8,
            'area_9' => $area_9,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['diagnostico/instrucciones']);
      }
    }

    public function actionObtenerPregResp(){

      if (isset($_POST['sig-seccion-canv'])) {
          $total = new Validaciones();
          $total->canvas(1);
      }
    }

    public function actionReporte(){
      $respuestas2 = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->all();

      $total = new Validaciones();
      if($total->diagEmp(2) <= 0){

          $area_1 = AreasCanvas::findOne('1');
          $area_2 = AreasCanvas::findOne('2');
          $area_3 = AreasCanvas::findOne('3');
          $area_4 = AreasCanvas::findOne('4');
          $area_5 = AreasCanvas::findOne('5');
          $area_6 = AreasCanvas::findOne('6');
          $area_7 = AreasCanvas::findOne('7');
          $area_8 = AreasCanvas::findOne('8');
          $area_9 = AreasCanvas::findOne('9');

          return $this->render('reporte', [
              'area_1' => $area_1,
              'area_2' => $area_2,
              'area_3' => $area_3,
              'area_4' => $area_4,
              'area_5' => $area_5,
              'area_6' => $area_6,
              'area_7' => $area_7,
              'area_8' => $area_8,
              'area_9' => $area_9,
          ]);
      } else {
        return $this->redirect(['diagnostico/instrucciones']);
      }
    }

    public function actionReporteGeneral(){
      $respuestas2 = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->all();

      $total = new Validaciones();
      if($total->diagEmp(2) <= 0){
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $area_1 = AreasCanvas::findOne('1');
          $area_2 = AreasCanvas::findOne('2');
          $area_3 = AreasCanvas::findOne('3');
          $area_4 = AreasCanvas::findOne('4');
          $area_5 = AreasCanvas::findOne('5');
          $area_6 = AreasCanvas::findOne('6');
          $area_7 = AreasCanvas::findOne('7');
          $area_8 = AreasCanvas::findOne('8');
          $area_9 = AreasCanvas::findOne('9');

          return $this->render('reporte_general', [
            'area_1' => $area_1,
            'area_2' => $area_2,
            'area_3' => $area_3,
            'area_4' => $area_4,
            'area_5' => $area_5,
            'area_6' => $area_6,
            'area_7' => $area_7,
            'area_8' => $area_8,
            'area_9' => $area_9,
          ]);
        }

      } else {
        return $this->redirect(['diagnostico/instrucciones']);
      }
    }
}
