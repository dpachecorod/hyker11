<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\DiagnosticosEmpresariales;
use common\models\SeccionesDiagnostico;
use common\models\PreguntasDiagnostico;
use common\models\RespuestasDiagnostico;
use common\models\UsuariosClientes;
use common\components\Validaciones;


class DiagnosticoController extends Controller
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
                        'actions' => ['instrucciones', 'cuestionario', 'resultado', 'editar', 'obtener-datos-graficas',
                        'obtener-datos-graficas-general', 'general', 'sig-seccion', 'reporte', 'reporte-general'],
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
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if(!$diagnostico){
            $diagnostico = new DiagnosticosEmpresariales();
            $diagnostico->id_planeacion = $planeacion->id;
            $diagnostico->id_cliente = \Yii::$app->user->getIdentity()->id_cliente;
            $diagnostico->id_usuario = \Yii::$app->user->getIdentity()->id;
            $diagnostico->fecha = date('Y-m-d H:i:s');
            $diagnostico->save(false);

            $secciones_diagnostico = SeccionesDiagnostico::find()->where('eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
            foreach ($secciones_diagnostico as $seccion) {
                $preguntas_diagnostico = PreguntasDiagnostico::find()->where('id_seccion = '.$seccion->id.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
                foreach ($preguntas_diagnostico as $pregunta) {
                    $respuesta = new RespuestasDiagnostico();
                    $respuesta->id_diagnostico = $diagnostico->id;
                    $respuesta->id_pregunta = $pregunta->id;
                    $respuesta->contestada = '0';
                    $respuesta->valor = '0';
                    $respuesta->comentarios = '';
                    $respuesta->eliminado = '0';
                    $respuesta->save(false);
                }
            }
            //$this->redirect(['diagnostico/resultado', 'id' => $diagnostico->id]);
        }

        $this->layout = 'dashboard_sb';

        $seccion = SeccionesHiker::findOne('2');

        return $this->render('instrucciones', [
            'seccion' => $seccion,
            'diagnostico' => $diagnostico,
        ]);
    }

    public function actionCuestionario($id)
    {

        $diagnostico = DiagnosticosEmpresariales::findOne($id);

        if($diagnostico){
            if($diagnostico->id_usuario == \Yii::$app->user->getIdentity()->id){
                if(isset($_POST['guardar'])){

                    foreach ($_POST['valor'] as $id_pregunta => $valor_respuesta) {

                        $respuesta = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id.' AND id_pregunta = '.$id_pregunta.' AND eliminado = 0')->one();
                        if(!$respuesta){
                            $respuesta = new RespuestasDiagnostico();
                        }

                        $respuesta->id_diagnostico = $diagnostico->id;
                        $respuesta->id_pregunta = $id_pregunta;
                        $respuesta->contestada = '1';
                        $respuesta->valor = $valor_respuesta;
                        $respuesta->comentarios = '';
                        $respuesta->eliminado = '0';
                        $respuesta->save(false);
                    }
                }

                $primeraSeccion = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->one();
                $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

                $total_preguntas = PreguntasDiagnostico::find()->select(['pregutas_diagnostico.*'])->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->count();
                $total_respuestas = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id.' AND contestada = 1 AND eliminado = 0')->count();

                $seccionesDataProvider = new ActiveDataProvider([
                    'query' => $modeloSecciones,
                    'pagination' => false,
                ]);

                return $this->render('cuestionario', [
                    'diagnostico' => $diagnostico,
                    'primeraSeccion' => $primeraSeccion,
                    'total_preguntas' => $total_preguntas,
                    'total_respuestas' => $total_respuestas,
                    'seccionesDataProvider' => $seccionesDataProvider,
                ]);
            }else{
                return $this->redirect(['diagnostico/instrucciones']);
            }
        }else{
            return $this->redirect(['diagnostico/instrucciones']);
        }
    }

    public function actionResultado($id){
        $diagnostico = DiagnosticosEmpresariales::findOne($id);
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();


        if($diagnostico){
            if($diagnostico->id_usuario == \Yii::$app->user->getIdentity()->id){

              $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*', 'respuestas_diagnostico.id_diagnostico'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.$planeacion->id.' AND diagnosticos_empresariales.id_usuario = '.$diagnostico->id_usuario.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0 AND secciones_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
              $acumulado = 0;
              $total_secciones = 0;
              foreach ($secciones as $key => $seccion) {
                  $acumulado += $seccion->obtenerPorcentaje($seccion->id_diagnostico);
                  $total_secciones++;
              }
              $porcentaje_total = round(($acumulado / $total_secciones), 2);

                $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);
                $seccionesDataProvider = new ActiveDataProvider([
                    'query' => $modeloSecciones,
                    'pagination' => false,
                ]);

                return $this->render('resultado', [
                    'usuario' => \Yii::$app->user->getIdentity(),
                    'diagnostico' => $diagnostico,
                    'seccionesDataProvider' => $seccionesDataProvider,
                    'porcentaje_total' => $porcentaje_total,
                ]);
            }else{
                return $this->redirect(['diagnostico/instrucciones']);
            }
        }else{
            return $this->redirect(['diagnostico/instrucciones']);
        }
    }

    public function actionEditar($id)
    {

        $diagnostico = DiagnosticosEmpresariales::findOne($id);

        if($diagnostico){
            if($diagnostico->id_usuario == \Yii::$app->user->getIdentity()->id){
                if(isset($_POST['guardar'])){

                    foreach ($_POST['valor'] as $id_pregunta => $valor_respuesta) {

                        $respuesta = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id.' AND id_pregunta = '.$id_pregunta.' AND eliminado = 0')->one();
                        if(!$respuesta){
                            $respuesta = new RespuestasDiagnostico();
                        }

                        $respuesta->id_diagnostico = $diagnostico->id;
                        $respuesta->id_pregunta = $id_pregunta;
                        $respuesta->contestada = '1';
                        $respuesta->valor = $valor_respuesta;
                        $respuesta->comentarios = '';
                        $respuesta->eliminado = '0';
                        $respuesta->save(false);
                    }

                    return $this->redirect(['diagnostico/resultado', 'id' => $diagnostico->id]);
                }

                $primeraSeccion = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->one();
                $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

                $total_preguntas = PreguntasDiagnostico::find()->select(['pregutas_diagnostico.*'])->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->count();
                $total_respuestas = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id.' AND contestada = 1 AND eliminado = 0')->count();

                $seccionesDataProvider = new ActiveDataProvider([
                    'query' => $modeloSecciones,
                    'pagination' => false,
                ]);

                return $this->render('editar', [
                    'diagnostico' => $diagnostico,
                    'primeraSeccion' => $primeraSeccion,
                    'total_preguntas' => $total_preguntas,
                    'total_respuestas' => $total_respuestas,
                    'seccionesDataProvider' => $seccionesDataProvider,
                ]);
            }else{
                return $this->redirect(['diagnostico/instrucciones']);
            }
        }else{
            return $this->redirect(['diagnostico/instrucciones']);
        }
    }

    public function actionGeneral(){
      if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();

        $usuarios = UsuariosClientes::find()->where('id_cliente = '.$cliente->id.' AND status = 10')->orderBy(['apellido' => SORT_ASC, 'nombre' => SORT_ASC])->all();

        $modeloSecciones = SeccionesDiagnostico::find()->where('eliminado = 0')->orderBy(['orden' => SORT_ASC]);
        $seccionesDataProvider = new ActiveDataProvider([
          'query' => $modeloSecciones,
          'pagination' => false,
        ]);

        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.$planeacion->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0 AND secciones_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $acumulado = 0;
        $total_secciones = 0;
        foreach ($secciones as $seccion) {
          $acumulado += $seccion->obtenerPorcentajeGlobal();
          $total_secciones++;
        }
        $porcentaje_total = round(($acumulado / $total_secciones), 2);

        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();

        return $this->render('general', [
          'diagnostico' => $diagnostico,
          'nombre_cliente' => $cliente->nombre,
          'usuarios' => $usuarios,
          'porcentaje_total' => $porcentaje_total,
          'seccionesDataProvider' => $seccionesDataProvider,
        ]);
      }
    }

    public function actionObtenerDatosGraficas()
    {
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$_POST['id_diagnostico'].' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $secciones_detalle = array();
        foreach ($secciones as $seccion) {
            $nombre_sep = explode(' ', $seccion->nombre);
            $iniciales = '';
            if(count($nombre_sep) > 1){
                foreach ($nombre_sep as $separacion) {
                    if(strlen($separacion) > 2){
                        $iniciales .= substr($separacion, 0, 1);
                    }
                }
            }else{
                $iniciales = substr($seccion->nombre, 0, 2);
            }
            $secciones_detalle[] = array(
                'id' => $seccion->id,
                'nombre' => $seccion->nombre,
                'iniciales' => $iniciales,
                'valor' => $seccion->obtenerPorcentaje($_POST['id_diagnostico']),
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'secciones' => $secciones_detalle,
        ];
    }

    public function actionObtenerDatosGraficasGeneral()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if($_POST['id_usuario'] == '0'){
            $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.$planeacion->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0 AND secciones_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
            $secciones_detalle = array();
            $acumulado = 0;
            $total_secciones = 0;
            foreach ($secciones as $seccion) {
                $nombre_sep = explode(' ', $seccion->nombre);
                $iniciales = '';
                if(count($nombre_sep) > 1){
                    foreach ($nombre_sep as $separacion) {
                        if(strlen($separacion) > 2){
                            $iniciales .= substr($separacion, 0, 1);
                        }
                    }
                }else{
                    $iniciales = substr($seccion->nombre, 0, 2);
                }
                $secciones_detalle[] = array(
                    'id' => $seccion->id,
                    'nombre' => $seccion->nombre,
                    'iniciales' => $iniciales,
                    'valor' => $seccion->obtenerPorcentajeGlobal(),
                );

                $acumulado += $seccion->obtenerPorcentajeGlobal();
                $total_secciones++;
            }

            if($total_secciones == 0)
                $porcentaje_total = '0.00';
            else
                $porcentaje_total = round(($acumulado / $total_secciones), 2);
        }else{
            $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*', 'respuestas_diagnostico.id_diagnostico'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.$planeacion->id.' AND diagnosticos_empresariales.id_usuario = '.$_POST['id_usuario'].' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0 AND secciones_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
            $secciones_detalle = array();
            $acumulado = 0;
            $total_secciones = 0;
            foreach ($secciones as $seccion) {
                $nombre_sep = explode(' ', $seccion->nombre);
                $iniciales = '';
                if(count($nombre_sep) > 1){
                    foreach ($nombre_sep as $separacion) {
                        if(strlen($separacion) > 2){
                            $iniciales .= substr($separacion, 0, 1);
                        }
                    }
                }else{
                    $iniciales = substr($seccion->nombre, 0, 2);
                }
                $secciones_detalle[] = array(
                    'id' => $seccion->id,
                    'nombre' => $seccion->nombre,
                    'iniciales' => $iniciales,
                    'valor' => $seccion->obtenerPorcentaje($seccion->id_diagnostico),
                );

                $acumulado += $seccion->obtenerPorcentaje($seccion->id_diagnostico);
                $total_secciones++;
            }

            if($total_secciones == 0)
                $porcentaje_total = '0.00';
            else
                $porcentaje_total = round(($acumulado / $total_secciones), 2);
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'secciones' => $secciones_detalle,
            'porcentaje_total' => $porcentaje_total,
        ];
    }

    public function actionReporte(){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
      $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
      $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

      $seccionesDataProvider = new ActiveDataProvider([
          'query' => $modeloSecciones,
          'pagination' => false,
      ]);

      return $this->render('reporte', [
          'usuario' => \Yii::$app->user->getIdentity(),
          'secciones' => $secciones,
          'diagnostico' => $diagnostico,
          'seccionesDataProvider' => $seccionesDataProvider,
      ]);
    }

    public function actionReporteGeneral(){
      if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])
            ->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')
            ->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')
            ->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')
            ->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $modeloSecciones = SeccionesDiagnostico::find()
            ->select(['secciones_diagnostico.*'])
            ->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')
            ->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')
            ->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')
            ->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

        $seccionesDataProvider = new ActiveDataProvider([
          'query' => $modeloSecciones,
          'pagination' => false,
        ]);

        return $this->render('reporte_general', [
          'usuario' => \Yii::$app->user->getIdentity(),
          'secciones' => $secciones,
          'diagnostico' => $diagnostico,
          'seccionesDataProvider' => $seccionesDataProvider,
        ]);
      }
    }

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-diagn'])) {
         $total = new Validaciones();
         $total->diagEmp(1);
      }
   }
}
