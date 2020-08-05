<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasCanvasFuturo;
use common\models\AvisosCanvasFuturo;
use common\models\PreguntasCanvasFuturo;
use common\models\RespuestasCanvasFuturo;
use common\models\RespuestasCanvas;
use common\components\Validaciones;


class CanvasFuturoController extends Controller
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
                        'actions' => ['instrucciones', 'lienzo',
                        'editar-respuestas', 'obtener-aviso', 'obtener-respuestas',
                        'obtener-mixto', 'obtener-aviso-elegir',
                        'obtener-respuestas-elegir', 'elegir-respuestas',
                        'general', 'sig-seccion', 'reporte', 'reporte-general',],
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

        if ($total->motor(2) == true) {
          $seccion = SeccionesHiker::findOne('11');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/motor/instrucciones']);
        }
    }

    public function actionLienzo()
    {
      $total = new Validaciones();

      if ($total->motor(2) == true) {
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if(isset($_POST['guardar'])){
            return $this->redirect(['canvas-futuro/resultado', 'id' => $canvas->id]);
        }

        $bandera = $total->canvasFuturo(2);
        $area_1 = AreasCanvasFuturo::findOne('1');
        $area_2 = AreasCanvasFuturo::findOne('2');
        $area_3 = AreasCanvasFuturo::findOne('3');
        $area_4 = AreasCanvasFuturo::findOne('4');
        $area_5 = AreasCanvasFuturo::findOne('5');
        $area_6 = AreasCanvasFuturo::findOne('6');
        $area_7 = AreasCanvasFuturo::findOne('7');
        $area_8 = AreasCanvasFuturo::findOne('8');
        $area_9 = AreasCanvasFuturo::findOne('9');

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
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/motor/instrucciones']);
      }
    }

    public function actionEditarRespuestas()
    {
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
            $cont = 0;

            if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
              RespuestasCanvasFuturo::updateAll(['eliminado' => 1], ' id_planeacion = '.$planeacion->id.' AND id_canvas != 0 AND id_area = '.$_POST['id_area_editar'].' AND eliminado = 0');
            } else {
              RespuestasCanvasFuturo::updateAll(['eliminado' => 1], ' id_planeacion = '.$planeacion->id.' AND id_canvas != 0 AND id_area = '.$_POST['id_area_editar'].' AND id_canvas = 0 AND eliminado = 0');
            }

            if(isset($_POST['respuesta'])){
              // echo "<pre>";
              // print_r($_POST['id_respuesta']);
              // echo "<pre>";
              // print_r($_POST['respuesta']);
              // echo "<pre>";
              // print_r($_POST['id_area_editar']);
              // print_r($planeacion);
              // exit();
                foreach ($_POST['respuesta'] as $key_respuesta => $respuesta) {
                    $respuesta_existente = RespuestasCanvasFuturo::find()->where('id = '.$_POST['id_respuesta'][$key_respuesta].' AND id_planeacion = '.$planeacion->id.' AND id_area = '.$_POST['id_area_editar'])->one();
                    if($respuesta_existente){
                      // echo "<pre>";
                      // print_r($respuesta_existente);
                      // exit();
                      $cont++;
                        $resp_canv = RespuestasCanvas::find()->where('id = '.$respuesta_existente->id_canvas)->one();
                        if($resp_canv){
                            $resp_canv->respuesta = $respuesta;
                            $resp_canv->save(false);
                        }
                        $respuesta_existente->respuesta = $respuesta;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->save(false);
                    }else{
                      // echo "<pre>";
                      // print_r('ELSE : '.$respuesta);
                      // exit();
                        $respuesta_existente = new RespuestasCanvasFuturo();

                        $respuesta_existente->id_planeacion = $planeacion->id;
                        $respuesta_existente->id_area = $_POST['id_area_editar'];
                        $respuesta_existente->respuesta = $respuesta;
                        $respuesta_existente->seleccionada = 0;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->id_usuario = \Yii::$app->user->getIdentity()->id;
                        $respuesta_existente->save(false);
                    }


                }
                // echo "<pre>";
                // print_r('cont : '.$cont);
                // exit();
            }
        }

        return $this->redirect(['canvas-futuro/lienzo']);
    }

    public function actionObtenerAviso()
    {
        $area = AreasCanvasFuturo::findOne($_POST['id_area']);

        $bandera_aviso = '0';
        $aviso = AvisosCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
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
        $area = AreasCanvasFuturo::findOne($_POST['id_area']);
        $id_usuario = \Yii::$app->user->getIdentity()->id;
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        $bandera_aviso = '0';
        $aviso = AvisosCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
        if(!$aviso){
            $aviso = new AvisosCanvasFuturo();
            $aviso->id_area = $_POST['id_area'];
            $aviso->id_planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion()->id;
        }

        $aviso->ocultar = $_POST['ocultar_aviso'];
        $aviso->save(false);
        $bandera_aviso = $aviso->ocultar;

        $preguntas = PreguntasCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();

        if ($tipo_usuario == 1) {

          // $respuestas = RespuestasCanvasFuturo::find()->select(['respuestas_canvas_futuro.*'])
          //               ->innerJoin('respuestas_canvas', 'respuestas_canvas_futuro.id_canvas = respuestas_canvas.id')
          //               ->where('respuestas_canvas_futuro.id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND respuestas_canvas_futuro.id_area = '.$_POST['id_area'].' AND respuestas_canvas_futuro.eliminado = 0 and respuestas_canvas.seleccionada = 1')->all();
          $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();

          foreach ($respuestas as $key => $resp) {
            $resp_canv = RespuestasCanvas::find()->where('id = '.$resp->id_canvas.' and seleccionada = 1 and eliminado = 0')->one();

            if (($resp->id_canvas != 0) && (!$resp_canv)) {
                unset($respuestas[$key]);
            }
          }

          $respuestas = array_values($respuestas);
        } else {
          $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND id_canvas = 0 AND id_usuario = '.$id_usuario.' AND eliminado = 0')->all();
          // echo "<pre>";
          // print_r($respuestas);
          // exit;
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
            'preguntas' => $preguntas,
            'respuestas' => $respuestas,
            'bandera_tipo_u' => $tipo_usuario
        ];
    }

    public function actionObtenerMixto()
    {
        $contenido = array();

        if($_POST['tipo'] == '1'){
            $preguntas = PreguntasCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();
            foreach ($preguntas as $pregunta) {
                $contenido[] = array('contenido' => $pregunta->pregunta);
            }
        }else{
            $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND eliminado = 0')->all();
            foreach ($respuestas as $respuesta) {
                $contenido[] = array('contenido' => $respuesta->respuesta);
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'filas' => $contenido,
        ];
    }

    public function actionObtenerAvisoElegir()
    {
        $area = AreasCanvasFuturo::findOne($_POST['id_area']);

        $bandera_aviso = '0';
        $aviso = AvisosCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
        if($aviso)
            $bandera_aviso = $aviso->ocultar_elegir;

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
        ];
    }

    public function actionObtenerRespuestasElegir()
    {
        $area = AreasCanvasFuturo::findOne($_POST['id_area']);

        $bandera_aviso = '0';
        $aviso = AvisosCanvasFuturo::find()->where('id_area = '.$_POST['id_area'].' AND id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND eliminado = 0')->one();
        if(!$aviso){
            $aviso = new AvisosCanvasFuturo();
            $aviso->id_area = $_POST['id_area'];
            $aviso->id_planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion()->id;
        }
        $aviso->ocultar_elegir = $_POST['ocultar_aviso'];
        $aviso->save(false);
        $bandera_aviso = $aviso->ocultar_elegir;

        $array_respuestas = array();
        $respuestas = RespuestasCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND seleccionada = 1 AND eliminado = 0')->all();
        foreach ($respuestas as $respuesta) {
            $elegida = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$_POST['id_area'].' AND id_canvas = '.$respuesta->id.' AND eliminado = 0')->one();

            $array_respuestas[] = array(
                'id' => $respuesta->id,
                'respuesta' => $respuesta->respuesta,
                'elegida' => $elegida ? ' checked' : '',
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
            'respuestas' => $array_respuestas,
        ];
    }

    public function actionElegirRespuestas()
    {
        if(isset($_POST['guardar'])){

            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
            RespuestasCanvasFuturo::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_area = '.$_POST['id_area_elegir'].' AND id_canvas != 0 AND eliminado = 0');

            if(isset($_POST['respuesta'])){
                foreach ($_POST['respuesta'] as $key_respuesta => $id_respuesta) {
                    $respuesta_existente = RespuestasCanvasFuturo::find()->where('id_planeacion = '.$planeacion->id.' AND id_canvas = '.$id_respuesta.' AND id_area = '.$_POST['id_area_elegir'])->one();
                    $respuesta_canvas = RespuestasCanvas::findOne($id_respuesta);
                    if($respuesta_existente){
                        $respuesta_existente->respuesta = $respuesta_canvas->respuesta;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->save(false);
                    }else{
                        $respuesta_existente = new RespuestasCanvasFuturo();
                        $respuesta_existente->id_planeacion = $planeacion->id;
                        $respuesta_existente->id_area = $_POST['id_area_elegir'];
                        $respuesta_existente->id_canvas = $id_respuesta;
                        $respuesta_existente->respuesta = $respuesta_canvas->respuesta;
                        $respuesta_existente->seleccionada = 0;
                        $respuesta_existente->eliminado = 0;
                        $respuesta_existente->id_usuario = \Yii::$app->user->getIdentity()->id;
                        $respuesta_existente->save(false);
                    }
                }
            }
        }

        return $this->redirect(['canvas-futuro/lienzo']);
    }

    public function actionGeneral(){
      $total = new Validaciones();

      if ($total->motor(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if(isset($_POST['guardar'])){
            if ($tipo_usuario == 1) {
              if (isset($_POST['elementos'])) {
                RespuestasCanvasFuturo::updateAll(['seleccionada' => 0], 'id_planeacion = '.$planeacion->id);

                foreach ($_POST['elementos'] as $id_area => $elementos) {
                    foreach ($elementos as $hey_elemento => $id_respuesta) {
                        $respuesta = RespuestasCanvasFuturo::findOne($id_respuesta);
                        if($respuesta){
                            $respuesta->seleccionada = '1';
                            $respuesta->save(false);
                        }
                    }
                }
              }
            }
        }

        $bandera = $total->canvasFuturo(2);
        $area_1 = AreasCanvasfuturo::findOne('1');
        $area_2 = AreasCanvasfuturo::findOne('2');
        $area_3 = AreasCanvasfuturo::findOne('3');
        $area_4 = AreasCanvasfuturo::findOne('4');
        $area_5 = AreasCanvasfuturo::findOne('5');
        $area_6 = AreasCanvasfuturo::findOne('6');
        $area_7 = AreasCanvasfuturo::findOne('7');
        $area_8 = AreasCanvasfuturo::findOne('8');
        $area_9 = AreasCanvasfuturo::findOne('9');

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
        return $this->redirect(['/motor/instrucciones']);
      }
    }

    public function actionReporte(){
      $total = new Validaciones();

      if ($total->motor(2) == true) {
        $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        $bandera = $total->canvasFuturo(2);
        $area_1 = AreasCanvasFuturo::findOne('1');
        $area_2 = AreasCanvasFuturo::findOne('2');
        $area_3 = AreasCanvasFuturo::findOne('3');
        $area_4 = AreasCanvasFuturo::findOne('4');
        $area_5 = AreasCanvasFuturo::findOne('5');
        $area_6 = AreasCanvasFuturo::findOne('6');
        $area_7 = AreasCanvasFuturo::findOne('7');
        $area_8 = AreasCanvasFuturo::findOne('8');
        $area_9 = AreasCanvasFuturo::findOne('9');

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
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/motor/reporte']);
      }
    }

    public function actionReporteGeneral(){
      $total = new Validaciones();

      if ($total->motor(2) == true) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

          $bandera = $total->canvasFuturo(2);
          $area_1 = AreasCanvasFuturo::findOne('1');
          $area_2 = AreasCanvasFuturo::findOne('2');
          $area_3 = AreasCanvasFuturo::findOne('3');
          $area_4 = AreasCanvasFuturo::findOne('4');
          $area_5 = AreasCanvasFuturo::findOne('5');
          $area_6 = AreasCanvasFuturo::findOne('6');
          $area_7 = AreasCanvasFuturo::findOne('7');
          $area_8 = AreasCanvasFuturo::findOne('8');
          $area_9 = AreasCanvasFuturo::findOne('9');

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
            'tipo_usuario' => $tipo_usuario,
            'bandera' => $bandera,
          ]);
        }
      } else {
        return $this->redirect(['/motor/reporte']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-cf'])) {
        $total = new Validaciones();
        $total->canvasFuturo(1);
      }
    }
}
