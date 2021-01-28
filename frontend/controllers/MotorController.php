<?php
namespace frontend\controllers;

use Yii;
use yii\db\Query;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AreasMotor;
use common\models\IndicadoresMotor;
use common\models\RespuestasAreasMotor;
use common\models\RespuestasIndicadoresAreas;
use common\models\PreguntasMotor;
use common\components\Validaciones;


class MotorController extends Controller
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
                        'actions' => ['instrucciones', 'seleccion', 'indicadores',
                        'motor', 'guardar-areas', 'guardar-indicadores',
                        'guardar-motor', 'obtener-areas', 'agregar-area', 'reporte',
                        'eliminar-area', 'sig-seccion', ],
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

        if ($total->valores(2) == true) {
          $seccion = SeccionesHiker::findOne('10');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/valores/instrucciones']);
        }
    }

    public function actionDesarrollo($destino = '12')
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $modeloAreas = AreasMotor::find()->where('eliminado = 0');
        $areasDataProvider = new ActiveDataProvider([
            'query' => $modeloAreas,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();
        $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();
        $respuestas_indicador_area = RespuestasIndicadoresAreas::find()->where('orden != 0 AND eliminado = 0')->orderBy(['id_respuesta_area' => SORT_ASC])->all();

        $pregunta_duda_1 = PreguntasMotor::findOne('1');
        $pregunta_duda_2 = PreguntasMotor::findOne('2');
        $pregunta_duda_3 = PreguntasMotor::findOne('3');
        $pregunta_duda_4 = PreguntasMotor::findOne('4');

        return $this->render('desarrollo', [
            'pregunta_duda_1' => $pregunta_duda_1,
            'pregunta_duda_2' => $pregunta_duda_2,
            'pregunta_duda_3' => $pregunta_duda_3,
            'pregunta_duda_4' => $pregunta_duda_4,
            'destino' => $destino,
            'areasDataProvider' => $areasDataProvider,
            'respuestas_areas_motor' => $respuestas_areas_motor,
            'respuesta_motor' => $respuesta_motor,
            'respuestas_indicador_area' => $respuestas_indicador_area,
        ]);
    }

    public function actionSeleccion()
    {
      $total = new Validaciones();

      if ($total->valores(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if ($tipoUsuario == 1) {
          $modeloAreas = AreasMotor::find()->where('eliminado = 0');
          $areasDataProvider = new ActiveDataProvider([
              'query' => $modeloAreas,
              'pagination' => [
                  'pageSize' => 100,
              ],
          ]);

          $modeloNuevasAreas = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = -1 AND descripcion NOT LIKE ""');
          $nuevasAreasDataProvider = new ActiveDataProvider([
              'query' => $modeloNuevasAreas,
              'pagination' => [
                  'pageSize' => 100,
              ],
          ]);


        } else {
          $modeloAreas = AreasMotor::find()->select(['areas_motor.*'])->innerJoin('respuestas_areas_motor', 'respuestas_areas_motor.id_area = areas_motor.id')->where('respuestas_areas_motor.id_planeacion = '.$planeacion->id.' AND respuestas_areas_motor.eliminado = 0 AND areas_motor.eliminado = 0');
          $areasDataProvider = new ActiveDataProvider([
              'query' => $modeloAreas,
              'pagination' => [
                  'pageSize' => 100,
              ],
          ]);

          $modeloNuevasAreas = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = -1 AND eliminado = 0 AND descripcion NOT LIKE ""');
          $nuevasAreasDataProvider = new ActiveDataProvider([
              'query' => $modeloNuevasAreas,
              'pagination' => [
                  'pageSize' => 100,
              ],
          ]);
        }

        $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();

        $pregunta_duda_1 = PreguntasMotor::findOne('1');

        return $this->render('seleccion', [
            'pregunta_duda_1' => $pregunta_duda_1,
            'respuestas_areas_motor' => $respuestas_areas_motor,
            'areasDataProvider' => $areasDataProvider,
            'nuevasAreasDataProvider' => $nuevasAreasDataProvider,
            'tipoUsuario'=> $tipoUsuario,
        ]);
      } else {
        return $this->redirect(['/valores/instrucciones']);
      }
    }

    public function actionGuardarAreas()
    {

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if(isset($_POST['guardar'])){
            if ($tipoUsuario == 1) {
              RespuestasAreasMotor::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id);
              if(isset($_POST['areas'])){
                  foreach ($_POST['areas'] as $key_area => $id_area) {
                      $respuesta_area = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = '.$id_area)->one();
                      if($respuesta_area){
                          $respuesta_area->eliminado = 0;
                      }else{
                          $respuesta_area = new RespuestasAreasMotor();
                          $respuesta_area->id_planeacion = $planeacion->id;
                          $respuesta_area->id_area = $id_area;
                          $respuesta_area->eliminado = 0;
                      }

                      $respuesta_area->save(false);
                  }
              }

              if(isset($_POST['nuevas_areas'])){
                  foreach ($_POST['nuevas_areas'] as $key_area => $id_area) {
                      $respuesta_area = RespuestasAreasMotor::findOne($id_area);
                      if($respuesta_area){
                        if(preg_replace('/\s+/', '', $respuesta_area->descripcion) != ''){
                            $respuesta_area->eliminado = 0;
                            $respuesta_area->save(false);
                        }
                      }
                  }
              }
            }
        }

        return $this->redirect('indicadores');
    }

    public function actionIndicadores()
    {
      $total = new Validaciones();

      if ($total->valores(2) == true) {
        //try {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
          $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
          // $resp_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' and eliminado = 0')->all();

          $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();
          
          $cont = count($respuestas_areas_motor);
          $query = new Query;
            $query->select([
                    'ria.id_respuesta_area',
                    'ria.id_indicador',
                    'ria.indicador',
                    'ria.orden',])
                ->from('respuestas_indicadores_areas ria')
                ->join('INNER JOIN', 'respuestas_areas_motor ram',
                            'ria.id_respuesta_area = ram.id')
                ->where('ram.id_planeacion = '.$planeacion->id.' AND ria.eliminado = 0 AND ram.eliminado = 0');
            $command = $query->createCommand();
            $indicadores = $command->queryAll();

          $pregunta_duda_2 = PreguntasMotor::findOne('2');

          return $this->render('indicadores', [
              'pregunta_duda_2' => $pregunta_duda_2,
              'respuestas_areas_motor' => $respuestas_areas_motor,
              'tipo_usuario' => $tipoUsuario,
              'indicadores' => $indicadores,
              'planeacion' => $planeacion,
              'cont' => 0,
          ]);
        /*} catch (\Exception $e) {
          //var_dump($e);
          echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }*/

      } else {
        return $this->redirect(['/valores/instrucciones']);
      }
    }

    public function actionGuardarIndicadores()
    {

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $bandera = 0;

        if(isset($_POST['indicador'])){
          // echo "<pre>";
          // print_r($_POST['indicador']);
          // exit();
          if ($tipoUsuario == 1) {
            $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();
            foreach ($respuestas_areas_motor as $respuesta_areas_motor) {
              RespuestasIndicadoresAreas::updateAll(['eliminado' => 1], 'id_respuesta_area = '.$respuesta_areas_motor->id);
            }

            try {
              foreach ($_POST['indicador'] as $id_area => $ids_indicadores) {

                  foreach ($ids_indicadores as $pos_indicador => $indicador) {
                    // echo "<pre>";
                    // print_r(substr($indicador, 0, 2));
                    // exit();
                      if(substr($indicador, 0, 2) == '0_'){
                          if(substr($indicador, 2, 1) == '+'){
                              $resto_indicador = substr($indicador, 3);
                              $resto_indicador_sep = explode('_', $resto_indicador);
                              $id_respuesta_indicador = $resto_indicador_sep[0];
                              $nuevo_indicador = RespuestasIndicadoresAreas::findOne($id_respuesta_indicador);
                              $texto_indicador = substr($indicador, 3 + 1 + strlen($id_respuesta_indicador));
                          }else{
                              $nuevo_indicador = new RespuestasIndicadoresAreas();
                              $texto_indicador = substr($indicador, 2);
                              $bandera = 1;
                          }
                          $nuevo_indicador->id_respuesta_area = $id_area;
                          $nuevo_indicador->id_indicador = 0;
                          $nuevo_indicador->indicador = $texto_indicador;
                          $nuevo_indicador->orden = isset($_POST['oculto'][$id_area][$pos_indicador]) ? $_POST['oculto'][$id_area][$pos_indicador] : '0';
                          $nuevo_indicador->eliminado = 0;

                          if ($bandera == 1) {
                            // echo "<pre>";
                            // print_r($nuevo_indicador);
                            // exit();
                          }
                      }else{
                          $indicador_buscado = IndicadoresMotor::findOne($indicador);

                          $nuevo_indicador = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$id_area.' AND id_indicador = '.$indicador.' AND eliminado = 1')->one();
                          if(!$nuevo_indicador){
                              $nuevo_indicador = new RespuestasIndicadoresAreas();
                          }
                          $nuevo_indicador->id_respuesta_area = $id_area;
                          $nuevo_indicador->id_indicador = $indicador;
                          $nuevo_indicador->indicador = $indicador_buscado->nombre;
                          $nuevo_indicador->orden = isset($_POST['oculto'][$id_area][$pos_indicador]) ? $_POST['oculto'][$id_area][$pos_indicador] : '0';
                          $nuevo_indicador->eliminado = 0;
                      }

                      // echo "<pre>";
                      // print_r($nuevo_indicador);
                      // exit();

                      $nuevo_indicador->save(false);
                  }
              }
            } catch (\Exception $e) {
                echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            }

          }
        }

        return $this->redirect('motor');
    }

    public function actionMotor()
    {
      $total = new Validaciones();

      if ($total->valores(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $bandera = $total->motor(2);

        $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->orderBy('descripcion', SORT_ASC)->all();
        $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();

        $pregunta_duda_3 = PreguntasMotor::findOne('3');
        $pregunta_duda_4 = PreguntasMotor::findOne('4');

        return $this->render('motor', [
            'pregunta_duda_3' => $pregunta_duda_3,
            'pregunta_duda_4' => $pregunta_duda_4,
            'respuestas_areas_motor' => $respuestas_areas_motor,
            'respuesta_motor' => $respuesta_motor,
            'tipo_usuario' => $tipoUsuario,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect(['/valores/instrucciones']);
      }
    }

    public function actionGuardarMotor()
    {

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

        if(isset($_POST['guardar'])){

            if ($tipoUsuario == 1) {
              $respuesta_indicador_area = RespuestasIndicadoresAreas::findOne($_POST['indicador_1']);
              if($respuesta_indicador_area){
                  $respuesta_indicador_area->orden = '2';
                  $respuesta_indicador_area->save(false);
              }

              $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();
              if(!$respuesta_motor){
                  $respuesta_motor = new RespuestasAreasMotor();
              }

              $respuesta_motor->id_planeacion = $planeacion->id;
              $respuesta_motor->id_area = 0;
              $respuesta_motor->descripcion = $_POST['motor_descripcion'];
              $respuesta_motor->save(false);
            }

            /*Yii::$app->session->setFlash('success', 'Guardado exitóso.');
        }else{
            Yii::$app->session->setFlash('error', 'Error al guardar.');*/
        }

        return $this->redirect('motor');
    }

    public function actionObtenerAreas()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->count();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'respuesta' => $respuesta_motor,
        ];
    }

    public function actionAgregarArea()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $respuesta_area = new RespuestasAreasMotor();
        $respuesta_area->id_planeacion = $planeacion->id;
        $respuesta_area->id_area = '-1';
        $respuesta_area->descripcion = $_POST['nombre'];
        $respuesta_area->eliminado = 0;
        $respuesta_area->save(false);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'id' => $respuesta_area->id,
        ];
    }

    public function actionEliminarArea()
    {
        $respuesta_area = RespuestasAreasMotor::findOne($_POST['id']);
        $respuesta_area->descripcion = '';

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'eliminado' => $respuesta_area->save(false) ? '1' : '0',
        ];
    }

    public function actionReporte(){
      $total = new Validaciones();

      if ($total->valores(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        $bandera = $total->motor(2);

        $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();

        $pregunta_duda_3 = PreguntasMotor::findOne('3');
        $pregunta_duda_4 = PreguntasMotor::findOne('4');

        $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();
        $cont = count($respuestas_areas_motor);
        $query = new Query;
          $query->select([
                  'ria.id_respuesta_area',
                  'ria.id_indicador',
                  'ria.indicador',
                  'ria.orden',])
              ->from('respuestas_indicadores_areas ria')
              ->join('INNER JOIN', 'respuestas_areas_motor ram',
                          'ria.id_respuesta_area = ram.id')
              ->where('ram.id_planeacion = '.$planeacion->id.' AND ria.eliminado = 0 AND ram.eliminado = 0')
              ->orderBy('ria.id_respuesta_area');
          $command = $query->createCommand();
          $indicadores = $command->queryAll();

        $pregunta_duda_2 = PreguntasMotor::findOne('2');

        $indicador_principal = RespuestasIndicadoresAreas::find()->select(['respuestas_indicadores_areas.indicador'])->innerJoin('respuestas_areas_motor', 'respuestas_areas_motor.id = respuestas_indicadores_areas.id_respuesta_area')->where('respuestas_areas_motor.id_planeacion = '.$planeacion->id.' AND respuestas_indicadores_areas.orden = 2 AND respuestas_indicadores_areas.eliminado = 0 AND respuestas_areas_motor.eliminado = 0')->one();

        return $this->render('reporte', [
            'pregunta_duda_2' => $pregunta_duda_2,
            'respuestas_areas_motor' => $respuestas_areas_motor,
            'tipo_usuario' => $tipoUsuario,
            'indicadores' => $indicadores,
            'planeacion' => $planeacion,
            'cont' => $cont,
            'pregunta_duda_3' => $pregunta_duda_3,
            'pregunta_duda_4' => $pregunta_duda_4,
            'respuesta_motor' => $respuesta_motor,
            'bandera' => $bandera,
            'indicador_principal' => $indicador_principal
        ]);
      } else {
        return $this->redirect(['/valores/instrucciones']);
      }
    }

    public function actionReporteGeneral(){
      $total = new Validaciones();

      if ($total->valores(2) == true) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
          $tipoUsuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
          $bandera = $total->motor(2);

          $respuesta_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();

          $pregunta_duda_3 = PreguntasMotor::findOne('3');
          $pregunta_duda_4 = PreguntasMotor::findOne('4');

          $respuestas_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area != 0 AND eliminado = 0')->all();
          $cont = count($respuestas_areas_motor);
          $query = new Query;
          $query->select([
            'ria.id_respuesta_area',
            'ria.id_indicador',
            'ria.indicador',
            'ria.orden',])
            ->from('respuestas_indicadores_areas ria')
            ->join('INNER JOIN', 'respuestas_areas_motor ram',
            'ria.id_respuesta_area = ram.id')
            ->where('ram.id_planeacion = '.$planeacion->id.' AND ria.eliminado = 0 AND ram.eliminado = 0')
            ->orderBy('ria.id_respuesta_area');
            $command = $query->createCommand();
            $indicadores = $command->queryAll();

            $pregunta_duda_2 = PreguntasMotor::findOne('2');

            $indicador_principal = RespuestasIndicadoresAreas::find()
              ->select(['respuestas_indicadores_areas.indicador'])
              ->innerJoin('respuestas_areas_motor', 'respuestas_areas_motor.id = respuestas_indicadores_areas.id_respuesta_area')
              ->where('respuestas_areas_motor.id_planeacion = '.$planeacion->id.' AND respuestas_indicadores_areas.orden = 2 AND respuestas_indicadores_areas.eliminado = 0 AND respuestas_areas_motor.eliminado = 0')
              ->one();

            return $this->render('reporte_general', [
              'pregunta_duda_2' => $pregunta_duda_2,
              'respuestas_areas_motor' => $respuestas_areas_motor,
              'tipo_usuario' => $tipoUsuario,
              'indicadores' => $indicadores,
              'planeacion' => $planeacion,
              'cont' => $cont,
              'pregunta_duda_3' => $pregunta_duda_3,
              'pregunta_duda_4' => $pregunta_duda_4,
              'respuesta_motor' => $respuesta_motor,
              'bandera' => $bandera,
              'indicador_principal' => $indicador_principal
            ]);
        }
      } else {
        return $this->redirect(['/valores/instrucciones']);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-motor'])) {
        $total = new Validaciones();
        $total->motor(1);
      }
    }
}
