<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\AvisosFoda;
use common\models\AreasFoda;
use common\models\ParametrosFoda;
use common\models\RespuestasFoda;
use common\models\AreasCanvas;
use common\models\PerspectivasAnalisis;
use common\models\Clientes;
use common\models\DiagnosticosEmpresariales;
use common\models\PreguntasDiagnostico;
use common\models\RespuestasDiagnostico;
use common\models\RespuestasAnalisis;
use common\models\ConfiguracionFoda;
use common\models\RespuestasObjetivosFoda;

use common\components\Validaciones;

class FodaController extends Controller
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
                        'actions' => ['instrucciones', 'panel', 'obtener-area',
                        'obtener-aviso', 'obtener-aviso-especifico',
                        'obtener-detalle', 'obtener-descartadas', 'guardar-previa',
                        'obtener-nueva-respuesta', 'eliminar-respuesta',
                        'guardar-configuracion', 'general', 'sig-seccion', 'event',
                        'reporte', 'reporte-general'],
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

        if ($total->analisis(2) == 4) {
          $seccion = SeccionesHiker::findOne('5');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect('/analisis/instrucciones');
        }
    }

    public function actionPanel($seccion = '0')
    {
      $total = new Validaciones();

      if ($total->analisis(2) == 4) {
        $bandera = $total->foda(2);
        $areas = AreasFoda::find()->where('eliminado = 0')->all();

        return $this->render('panel', [
            'areas' => $areas,
            'seccion' => $seccion,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect('/analisis/instrucciones');
      }
    }

    public function actionGeneral($seccion = '1')
    {
      $total = new Validaciones();

      if ($total->analisis(2) == 4) {
        $bandera = $total->foda(2);
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $respuestasFoda = RespuestasFoda::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();

        $modeloRespuestas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
        ]);

        $modeloRespuestas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
        ]);

        $modeloRespuestas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
        ]);

        $modeloRespuestas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
        ]);

        if(isset($_POST['guardar'])){
          if (isset($_POST['cb'])) {
            RespuestasFoda::updateAll(['seleccionada' => 0], 'id_planeacion = '.$planeacion->id);

            $respuesta = RespuestasFoda::find()->all();

            foreach ($_POST['cb'] as $key => $value) {
              $respuesta = RespuestasFoda::findOne($value);
              $respuesta->seleccionada = '1';

              $respuesta->save(false);
            }
          }
        }

        return $this->render('general', [
            'respuestasFoda' => $respuestasFoda,
            // 'respuestas0DataProvider' => $respuestas0DataProvider,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            'seccion' => $seccion,
            'bandera' => $bandera,
        ]);
      } else {
        return $this->redirect('/analisis/instrucciones');
      }
    }

    public function actionObtenerArea()
    {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;
        $area_elegida = AreasFoda::findOne($_POST['id']);
        $respuestas = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND eliminado = 0')->all();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area_elegida,
            'respuestas' => $respuestas,
        ];
    }

    public function actionObtenerAviso()
    {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        $area = AreasFoda::findOne($_POST['id']);

        $bandera_aviso = '0';
        $tipo_aviso = '1';
        $respuestas_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND eliminado = 0')->all();
        $aviso = AvisosFoda::find()->where('id_area = '.$_POST['id'].' AND id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
        if($aviso){
            if(count($respuestas_elegida) > 0){
                $tipo_aviso = '2';
                $bandera_aviso = $aviso->ocultar_2;
            }else{
                $tipo_aviso = '1';
                $bandera_aviso = $aviso->ocultar_1;
            }
        }else{
            if(count($respuestas_elegida) > 0){
                $tipo_aviso = '2';
            }else{
                $tipo_aviso = '1';
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'tipo' => $tipo_aviso,
            'aviso' => $bandera_aviso,
            'respuestas' => $respuestas_elegida,
        ];
    }

    public function actionObtenerAvisoEspecifico()
    {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        $area = AreasFoda::findOne($_POST['id']);

        $bandera_aviso = '0';
        $aviso = AvisosFoda::find()->where('id_area = '.$_POST['id'].' AND id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
        if($aviso){
            if($_POST['tipo'] == '1'){
                $bandera_aviso = $aviso->ocultar_1;
            }else{
                $bandera_aviso = $aviso->ocultar_2;
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area,
            'aviso' => $bandera_aviso,
        ];
    }

    public function actionObtenerDetalle()
    {
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        $area_elegida = AreasFoda::findOne($_POST['id']);
        $respuestas_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND eliminado = 0')->all();
        $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->orderBy('nombre', SORT_ASC)->all();
        $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy('nombre', SORT_ASC)->all();

        $aviso = AvisosFoda::find()->where('id_area = '.$_POST['id'].' AND id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
        if(!$aviso){
            $aviso = new AvisosFoda();
            $aviso->id_area = $_POST['id'];
            $aviso->id_planeacion = $id_planeacion;
        }
        if($_POST['tipo_aviso'] == '1')
            $aviso->ocultar_1 = $_POST['ocultar_aviso'];
        if($_POST['tipo_aviso'] == '2')
            $aviso->ocultar_2 = $_POST['ocultar_aviso'];
        $aviso->save(false);

        $preguntas = array();
        $dui = array();
        if(count($respuestas_elegida) == 0){
            $id_planeacion = 0;
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
            if($planeacion)
                $id_planeacion = $planeacion->id;

            $parametros_foda = ParametrosFoda::findOne('1');

            if($_POST['id'] == '1'){
                $id_diagnostico = 0;
                $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$id_planeacion.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
                if($diagnostico)
                    $id_diagnostico = $diagnostico->id;

                $cliente = Clientes::findOne(\Yii::$app->user->getIdentity()->id_cliente);

                $preguntas = array();
                $preguntas_insignia = PreguntasDiagnostico::find()->where('insignia = 1 AND eliminado = 0')->all();
                foreach ($preguntas_insignia as $pregunta) {
                    $respuesta_diagnostico = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id_diagnostico.' AND id_pregunta = '.$pregunta->id.' AND eliminado = 0')->one();
                    $contenido = '';
                    if($respuesta_diagnostico){
                        $configuracion_foda = ConfiguracionFoda::find()->where('id_tipo_empresa = '.$cliente->obtenerIdTipoEmpresa().' AND eliminado = 0')->one();
                        if($respuesta_diagnostico->obtenerValorGlobal() >= $configuracion_foda->min_f && $respuesta_diagnostico->obtenerValorGlobal() <= $configuracion_foda->max_f){
                            $contenido = $pregunta->favorable;
                        }
                        $dui[] = $respuesta_diagnostico->obtenerValorGlobal().' - '.$configuracion_foda->min_f.' - '.$configuracion_foda->max_f;
                    }
                    if($contenido != ''){
                        $preguntas[] = array(
                            'id' => $pregunta->id,
                            'contenido' => $contenido,
                        );
                    }
                }
            }

            if($_POST['id'] == '2'){
                $respuestas = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$id_planeacion.' AND tipo = 2 AND (probabilidad * impacto) >= '.$parametros_foda->min_riesgo.' AND seleccionada = 1 AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC])->all();

                foreach ($respuestas as $respuesta) {
                    $preguntas[] = array(
                        'id' => $respuesta->id,
                        'contenido' => $respuesta->respuesta,
                    );
                }
            }

            if($_POST['id'] == '3'){
                $id_diagnostico = 0;
                $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$id_planeacion.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
                if($diagnostico)
                    $id_diagnostico = $diagnostico->id;

                $cliente = Clientes::findOne(\Yii::$app->user->getIdentity()->id_cliente);

                $preguntas = array();
                $preguntas_insignia = PreguntasDiagnostico::find()->where('insignia = 1 AND eliminado = 0')->all();
                foreach ($preguntas_insignia as $pregunta) {
                    $respuesta_diagnostico = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id_diagnostico.' AND id_pregunta = '.$pregunta->id.' AND eliminado = 0')->one();
                    $contenido = '';
                    if($respuesta_diagnostico){
                        $configuracion_foda = ConfiguracionFoda::find()->where('id_tipo_empresa = '.$cliente->obtenerIdTipoEmpresa().' AND eliminado = 0')->one();
                        if($respuesta_diagnostico->obtenerValorGlobal() >= $configuracion_foda->min_d && $respuesta_diagnostico->obtenerValorGlobal() <= $configuracion_foda->max_d){
                            $contenido = $pregunta->desfavorable;
                        }
                        $dui[] = $respuesta_diagnostico->obtenerValorGlobal().' - '.$configuracion_foda->min_d.' - '.$configuracion_foda->max_d;
                    }
                    if($contenido != ''){
                        $preguntas[] = array(
                            'id' => $pregunta->id,
                            'contenido' => $contenido,
                        );
                    }
                }
            }

            if($_POST['id'] == '4'){
                $respuestas = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$id_planeacion.' AND tipo = 1 AND (probabilidad * impacto) >= '.$parametros_foda->min_riesgo.' AND seleccionada = 1 AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC])->all();

                foreach ($respuestas as $respuesta) {
                    $preguntas[] = array(
                        'id' => $respuesta->id,
                        'contenido' => $respuesta->respuesta,
                    );
                }
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area_elegida,
            'dui' => $dui,
            'respuestas' => $respuestas_elegida,
            'preguntas' => $preguntas,
            'opciones_canvas' => $opciones_canvas,
            'opciones_perspectivas' => $opciones_perspectivas,
        ];
    }

    public function actionObtenerDescartadas()
    {
        $area_elegida = AreasFoda::findOne($_POST['id']);
        $parametros_foda = ParametrosFoda::findOne('1');

        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        $aviso = AvisosFoda::find()->where('id_area = '.$_POST['id'].' AND id_planeacion = '.$id_planeacion.' AND eliminado = 0')->one();
        if(!$aviso){
            $aviso = new AvisosFoda();
            $aviso->id_area = $_POST['id'];
            $aviso->id_planeacion = $id_planeacion;
        }
        if($_POST['tipo_aviso'] == '1')
            $aviso->ocultar_1 = $_POST['ocultar_aviso'];
        if($_POST['tipo_aviso'] == '2')
            $aviso->ocultar_2 = $_POST['ocultar_aviso'];
        $aviso->save(false);

        if($_POST['id'] == '1'){
            $id_diagnostico = 0;
            $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$id_planeacion.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
            if($diagnostico)
                $id_diagnostico = $diagnostico->id;

            $cliente = Clientes::findOne(\Yii::$app->user->getIdentity()->id_cliente);

            $preguntas = array();
            $preguntas_insignia = PreguntasDiagnostico::find()->where('insignia = 1 AND eliminado = 0')->all();
            foreach ($preguntas_insignia as $pregunta) {
                $elegida = '0';
                $respuesta_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND id_padre = '.$pregunta->id.' AND eliminado = 0')->one();
                if($respuesta_elegida){
                    $elegida = '1';
                }
                $respuesta_diagnostico = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id_diagnostico.' AND id_pregunta = '.$pregunta->id.' AND eliminado = 0')->one();
                $contenido = '';
                /*if($respuesta_diagnostico){
                    if($cliente->obtenerIdTipoEmpresa() == '1'){
                        if($respuesta_diagnostico->obtenerValorGlobal() >= 50 && $respuesta_diagnostico->obtenerValorGlobal() <= 100){
                            $contenido = $pregunta->favorable;
                        }
                    }

                    if($cliente->obtenerIdTipoEmpresa() == '2'){
                        if($respuesta_diagnostico->obtenerValorGlobal() >= 75 && $respuesta_diagnostico->obtenerValorGlobal() <= 100){
                            $contenido = $pregunta->favorable;
                        }
                    }

                    if($cliente->obtenerIdTipoEmpresa() == '3'){
                        if($respuesta_diagnostico->obtenerValorGlobal() == 100){
                            $contenido = $pregunta->favorable;
                        }
                    }
                }*/

                if($respuesta_diagnostico){
                    $configuracion_foda = ConfiguracionFoda::find()->where('id_tipo_empresa = '.$cliente->obtenerIdTipoEmpresa().' AND eliminado = 0')->one();
                    if($respuesta_diagnostico->obtenerValorGlobal() >= $configuracion_foda->min_f && $respuesta_diagnostico->obtenerValorGlobal() <= $configuracion_foda->max_f){
                        $contenido = $pregunta->favorable;
                    }
                    $dui[] = $respuesta_diagnostico->obtenerValorGlobal().' - '.$configuracion_foda->min_f.' - '.$configuracion_foda->max_f;
                }

                if($contenido != ''){
                    $preguntas[] = array(
                        'id' => $pregunta->id,
                        'contenido' => $contenido,
                        'elegida' => $elegida,
                    );
                }
            }
        }

        if($_POST['id'] == '2'){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
            $respuestas = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$id_planeacion.' AND tipo = 2 AND (probabilidad * impacto) >= '.$parametros_foda->min_riesgo.' AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC])->all();

            foreach ($respuestas as $respuesta) {

                $elegida = '0';
                $respuesta_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND id_padre = '.$respuesta->id.' AND eliminado = 0')->one();
                if($respuesta_elegida){
                    $elegida = '1';
                }

                $preguntas[] = array(
                    'id' => $respuesta->id,
                    'contenido' => $respuesta->respuesta,
                    'elegida' => $elegida,
                );
            }
        }

        if($_POST['id'] == '3'){
            $id_diagnostico = 0;
            $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$id_planeacion.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
            if($diagnostico)
                $id_diagnostico = $diagnostico->id;

            $cliente = Clientes::findOne(\Yii::$app->user->getIdentity()->id_cliente);

            $preguntas = array();
            $preguntas_insignia = PreguntasDiagnostico::find()->where('insignia = 1 AND eliminado = 0')->all();
            foreach ($preguntas_insignia as $pregunta) {
                $elegida = '0';
                $respuesta_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND id_padre = '.$pregunta->id.' AND eliminado = 0')->one();
                if($respuesta_elegida){
                    $elegida = '1';
                }
                $respuesta_diagnostico = RespuestasDiagnostico::find()->where('id_diagnostico = '.$id_diagnostico.' AND id_pregunta = '.$pregunta->id.' AND eliminado = 0')->one();
                $contenido = '';
                /*if($respuesta_diagnostico){
                    if($cliente->obtenerIdTipoEmpresa() == '1'){
                        if($respuesta_diagnostico->obtenerValorGlobal() == 0){
                            $contenido = $pregunta->desfavorable;
                        }
                    }

                    if($cliente->obtenerIdTipoEmpresa() == '2'){
                        if($respuesta_diagnostico->obtenerValorGlobal() >= 0 && $respuesta_diagnostico->obtenerValorGlobal() <= 25){
                            $contenido = $pregunta->desfavorable;
                        }
                    }

                    if($cliente->obtenerIdTipoEmpresa() == '3'){
                        if($respuesta_diagnostico->obtenerValorGlobal() >= 0 && $respuesta_diagnostico->obtenerValorGlobal() <= 50){
                            $contenido = $pregunta->desfavorable;
                        }
                    }
                }*/
                if($respuesta_diagnostico){
                    $configuracion_foda = ConfiguracionFoda::find()->where('id_tipo_empresa = '.$cliente->obtenerIdTipoEmpresa().' AND eliminado = 0')->one();
                    if($respuesta_diagnostico->obtenerValorGlobal() >= $configuracion_foda->min_d && $respuesta_diagnostico->obtenerValorGlobal() <= $configuracion_foda->max_d){
                        $contenido = $pregunta->desfavorable;
                    }
                    $dui[] = $respuesta_diagnostico->obtenerValorGlobal().' - '.$configuracion_foda->min_d.' - '.$configuracion_foda->max_d;
                }
                if($contenido != ''){
                    $preguntas[] = array(
                        'id' => $pregunta->id,
                        'contenido' => $contenido,
                        'elegida' => $elegida,
                    );
                }
            }
        }

        if($_POST['id'] == '4'){
            $respuestas = RespuestasAnalisis::find()->select(['respuestas_analisis.*', '(probabilidad * impacto) as riesgo'])->where('id_planeacion = '.$id_planeacion.' AND tipo = 1 AND (probabilidad * impacto) >= '.$parametros_foda->min_riesgo.' AND eliminado = 0')->orderBy(['riesgo' => SORT_DESC])->all();

            foreach ($respuestas as $respuesta) {

                $elegida = '0';
                $respuesta_elegida = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id'].' AND id_padre = '.$respuesta->id.' AND eliminado = 0')->one();
                if($respuesta_elegida){
                    $elegida = '1';
                }

                $preguntas[] = array(
                    'id' => $respuesta->id,
                    'contenido' => $respuesta->respuesta,
                    'elegida' => $elegida,
                );
            }
        }

        $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->all();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'area' => $area_elegida,
            'dui' => $dui,
            'preguntas' => $preguntas,
        ];
    }

    public function actionGuardarPrevia(){
        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        if($_POST['id_area'] == '1' || $_POST['id_area'] == '3'){
            RespuestasFoda::updateAll(['eliminado' => 1], 'id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id_area'].' AND id_padre != 0');

            if(isset($_POST['preguntas_elegidas'])){
                foreach ($_POST['preguntas_elegidas'] as $pregunta_elegida) {

                    $respuesta = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id_area'].' AND id_padre = '.$pregunta_elegida)->one();
                    if(!$respuesta){
                        $respuesta = new RespuestasFoda();
                        $respuesta->id_planeacion = $id_planeacion;
                        $respuesta->id_area_foda = $_POST['id_area'];
                        $respuesta->id_padre = $pregunta_elegida;
                        $respuesta->id_area_canvas = 0;
                        $respuesta->id_perspectiva = 0;
                    }
                    $respuesta->eliminado = 0;

                    $pregunta_diagnostico = PreguntasDiagnostico::findOne($pregunta_elegida);
                    if($_POST['id_area'] == '1')
                        $respuesta->contenido = $pregunta_diagnostico->favorable;
                    else
                        $respuesta->contenido = $pregunta_diagnostico->desfavorable;
                    $respuesta->save(false);
                }
            }
        }

        if($_POST['id_area'] == '2' || $_POST['id_area'] == '4'){
            RespuestasFoda::updateAll(['eliminado' => 1], 'id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id_area'].' AND id_padre != 0');

            if(isset($_POST['preguntas_elegidas'])){
                foreach ($_POST['preguntas_elegidas'] as $pregunta_elegida) {
                    $respuesta = RespuestasFoda::find()->where('id_planeacion = '.$id_planeacion.' AND id_area_foda = '.$_POST['id_area'].' AND id_padre = '.$pregunta_elegida)->one();
                    $respuesta_analisis = RespuestasAnalisis::findOne($pregunta_elegida);
                    if(!$respuesta){
                        $respuesta = new RespuestasFoda();
                        $respuesta->id_planeacion = $id_planeacion;
                        $respuesta->id_area_foda = $_POST['id_area'];
                        $respuesta->id_padre = $pregunta_elegida;
                        $respuesta->id_area_canvas = $respuesta_analisis->id_area_canvas;
                        $respuesta->id_perspectiva = $respuesta_analisis->id_perspectiva;
                    }

                    $respuesta->contenido = $respuesta_analisis->respuesta;
                    $respuesta->eliminado = 0;

                    $respuesta->save(false);
                }
            }
        }

        return $this->redirect(['foda/panel', 'seccion' => $_POST['seccion']]);
    }

    public function actionObtenerNuevaRespuesta()
    {

        $id_planeacion = 0;
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        if($planeacion)
            $id_planeacion = $planeacion->id;

        $respuesta_foda = new RespuestasFoda();
        $respuesta_foda->id_planeacion = $planeacion->id;
        $respuesta_foda->id_area_foda = $_POST['id'];
        $respuesta_foda->seleccionada = 0;
        $respuesta_foda->eliminado = 1;
        $respuesta_foda->save(false);

        $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->all();
        $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->all();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'id_respuesta' => $respuesta_foda->id,
            'opciones_canvas' => $opciones_canvas,
            'opciones_perspectivas' => $opciones_perspectivas,
        ];
    }

    public function actionEliminarRespuesta()
    {
        $respuesta_foda = RespuestasFoda::findOne($_POST['id_respuesta']);
        $respuesta_foda->eliminado = '1';
        $resultado = 0;
        if($respuesta_foda->save(false))
            $resultado = 1;

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'resultado' => $resultado
        ];
    }

    public function actionGuardarConfiguracion(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if(isset($_POST['id_respuesta'])){
            foreach ($_POST['id_respuesta'] as $key_respuesta => $id_respuesta) {
                $respuesta_foda = RespuestasFoda::findOne($id_respuesta);
                $respuesta_foda->id_area_canvas = $_POST['id_area_canvas'][$key_respuesta];
                $respuesta_foda->id_perspectiva = $_POST['id_perspectiva'][$key_respuesta];
                $respuesta_foda->contenido = $_POST['respuesta'][$key_respuesta];
                $respuesta_foda->eliminado = 0;
                $respuesta_foda->save(false);

                $resp_analisis = RespuestasAnalisis::find()->where('id = '.$respuesta_foda->id_padre.' and eliminado = 0')->one();

                if ($resp_analisis) {
                  $resp_analisis->id_area_canvas = $respuesta_foda->id_area_canvas;
                  $resp_analisis->id_perspectiva = $respuesta_foda->id_perspectiva;
                  $resp_analisis->respuesta = $respuesta_foda->contenido;

                  $resp_analisis->save();
                }
            }
        }

        return $this->redirect(['foda/panel']);
    }

    public function actionReporte(){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $f_cont = count($respuestas_elegidas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND eliminado = 0')->all());
      $o_cont = count($respuestas_elegidas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND eliminado = 0')->all());
      $d_cont = count($respuestas_elegidas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND eliminado = 0')->all());
      $a_cont = count($respuestas_elegidas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND eliminado = 0')->all());

      $respuestas_elegidas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestas1DataProvider = new ActiveDataProvider([
          'query' => $respuestas_elegidas1,
          'pagination' => false,
      ]);

      $respuestas_elegidas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestas2DataProvider = new ActiveDataProvider([
          'query' => $respuestas_elegidas2,
          'pagination' => false,
      ]);

      $respuestas_elegidas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestas3DataProvider = new ActiveDataProvider([
          'query' => $respuestas_elegidas3,
          'pagination' => false,
      ]);

      $respuestas_elegidas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestas4DataProvider = new ActiveDataProvider([
          'query' => $respuestas_elegidas4,
          'pagination' => false,
      ]);


      return $this->render('reporte', [
          'respuestas1DataProvider' => $respuestas1DataProvider,
          'respuestas2DataProvider' => $respuestas2DataProvider,
          'respuestas3DataProvider' => $respuestas3DataProvider,
          'respuestas4DataProvider' => $respuestas4DataProvider,
          'f_cont' => $f_cont,
          'o_cont' => $o_cont,
          'd_cont' => $d_cont,
          'a_cont' => $a_cont,
      ]);
    }

    public function actionReporteGeneral(){
      $total = new Validaciones();

      if ($total->analisis(2) == 4) {
        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $bandera = $total->foda(2);
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

          $respuestasFoda = RespuestasFoda::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();

          $modeloRespuestas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas1DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas1,
            'pagination' => false,
          ]);

          $modeloRespuestas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas2DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas2,
            'pagination' => false,
          ]);

          $modeloRespuestas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas3DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas3,
            'pagination' => false,
          ]);

          $modeloRespuestas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
          $respuestas4DataProvider = new ActiveDataProvider([
            'query' => $modeloRespuestas4,
            'pagination' => false,
          ]);


          return $this->render('reporte_general', [
            'respuestasFoda' => $respuestasFoda,
            'respuestas0DataProvider' => $respuestas0DataProvider,
            'respuestas1DataProvider' => $respuestas1DataProvider,
            'respuestas2DataProvider' => $respuestas2DataProvider,
            'respuestas3DataProvider' => $respuestas3DataProvider,
            'respuestas4DataProvider' => $respuestas4DataProvider,
            'seccion' => $seccion,
            'bandera' => $bandera,
            ]);
        }
      } else {
        return $this->redirect('/analisis/instrucciones');
      }
    }

    public function actionSigSeccion(){
      /* Se busca que existan respuestas en la tabla "respuestas_foda" que toma
      4 áreas, revisamos que exista al menos una respuesta a cada área,
      tomando en cuenta la planeación a la que pertenece el usuario */
      if (isset($_POST['sig-seccion-foda'])) {
        $total = new Validaciones();
        $total->foda(1);
      }
    }

    //Evento después de un "abort" desde jquery
    public function actionEvent(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      return 2;
    }
}
