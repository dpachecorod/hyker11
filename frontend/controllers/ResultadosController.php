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
use common\models\AreasCanvas;
use common\models\AvisosCanvas;
use common\models\PreguntasCanvas;
use common\models\RespuestasCanvas;
use common\models\DiagnosticosEmpresariales;
use common\models\SeccionesDiagnostico;
use common\models\SeccionesAnalisis;
use common\models\PerspectivasAnalisis;
use common\models\RespuestasAnalisis;
use common\models\RespuestasFoda;
use common\models\PromesasMarca;
use common\models\AreasCompetencias;
use common\models\Competencias;
use common\models\Competidores;
use common\models\ParametrosMision;
use common\models\RespuestasMision;
use common\models\RespuestasProposito;
use common\models\ParametrosVision;
use common\models\RespuestasVision;
use common\components\Validaciones;
use common\models\AreasMotor;
use common\models\IndicadoresMotor;
use common\models\RespuestasAreasMotor;
use common\models\RespuestasIndicadoresAreas;
use common\models\PreguntasMotor;
use common\models\AreasCanvasFuturo;
use common\models\PerspectivasTipoEmpresa;
use common\models\RespuestasObjetivos;
use common\models\UsuariosClientes;
use common\models\PlaneacionMeses;
use common\models\Iniciativas;
use common\models\ResultadosIniciativas;
// use frontend\web\plugin\tcpdf\TCPDF;

use TCPDF;


class ResultadosController extends Controller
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
                        'actions' => ['reporte', 'obtener-datos-graficas', 'reporte-general',
                                      'obtener-datos-graficas-general', 'generar-pdf',
                                      'obtener-datos-graficas-compet', 'diagnostico'],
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

    public function actionDiagnostico(){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
      $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
      $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

      $seccionesDataProvider = new ActiveDataProvider([
          'query' => $modeloSecciones,
          'pagination' => false,
      ]);

      return $this->render('diagnostico', [
          'usuario' => \Yii::$app->user->getIdentity(),
          'secciones' => $secciones,
          'diagnostico' => $diagnostico,
          'seccionesDataProvider' => $seccionesDataProvider,
      ]);
    }

    public function actionReporte()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        /*Diagnostico Empresarial*/
        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

        $seccionesDataProvider = new ActiveDataProvider([
            'query' => $modeloSecciones,
            'pagination' => false,
        ]);

        /*Canvas*/
        $area_1 = AreasCanvas::findOne('1');
        $area_2 = AreasCanvas::findOne('2');
        $area_3 = AreasCanvas::findOne('3');
        $area_4 = AreasCanvas::findOne('4');
        $area_5 = AreasCanvas::findOne('5');
        $area_6 = AreasCanvas::findOne('6');
        $area_7 = AreasCanvas::findOne('7');
        $area_8 = AreasCanvas::findOne('8');
        $area_9 = AreasCanvas::findOne('9');

        /*ANÁLISIS*/
        $userID = \Yii::$app->user->getIdentity()->id;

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

        /*FODA*/
        $f_cont = count($respuestas_elegidas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND eliminado = 0')->all());
        $o_cont = count($respuestas_elegidas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND eliminado = 0')->all());
        $d_cont = count($respuestas_elegidas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND eliminado = 0')->all());
        $a_cont = count($respuestas_elegidas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND eliminado = 0')->all());

        $respuestas_elegidas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respFoda1DataProvider = new ActiveDataProvider([
            'query' => $respuestas_elegidas1,
            'pagination' => false,
        ]);

        $respuestas_elegidas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respFoda2DataProvider = new ActiveDataProvider([
            'query' => $respuestas_elegidas2,
            'pagination' => false,
        ]);

        $respuestas_elegidas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respFoda3DataProvider = new ActiveDataProvider([
            'query' => $respuestas_elegidas3,
            'pagination' => false,
        ]);

        $respuestas_elegidas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
        $respFoda4DataProvider = new ActiveDataProvider([
            'query' => $respuestas_elegidas4,
            'pagination' => false,
        ]);


        /*COMPETENCIAS*/
        $promesa = PromesasMarca::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

        $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
        $areasDataProvider = new ActiveDataProvider([
            'query' => $areas_competencias,
            'pagination' => false,
        ]);


        /*REPORTE MISIÓN*/
        $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $parametros = ParametrosMision::findOne('1');

        /*REPORTE PROPÓSITO*/
        $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();


        /*VISIÓN*/
        $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $parametros_vision = ParametrosVision::findOne('1');
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();


        /*MOTOR ECONÓMICO*/
        $total = new Validaciones();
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


        /*CANVAS FUTURO*/
        $area_1_cf = AreasCanvasFuturo::findOne('1');
        $area_2_cf = AreasCanvasFuturo::findOne('2');
        $area_3_cf = AreasCanvasFuturo::findOne('3');
        $area_4_cf = AreasCanvasFuturo::findOne('4');
        $area_5_cf = AreasCanvasFuturo::findOne('5');
        $area_6_cf = AreasCanvasFuturo::findOne('6');
        $area_7_cf = AreasCanvasFuturo::findOne('7');
        $area_8_cf = AreasCanvasFuturo::findOne('8');
        $area_9_cf = AreasCanvasFuturo::findOne('9');


        /*OBJETIVOS ESTRATÉGICOS*/
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
        $objetivos_totales = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();


        /*SEGUIMIENTO*/
        $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();

        $params = array();

        foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
            $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
        }

        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC])->all();

        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

        $total_iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();

        $total_resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();
        $total_cumplidos = ResultadosIniciativas::find()->select(['resultados_iniciativas.*'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.resultado = 1 AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();

        $fecha_inicio_seg = strtotime($planeacion->fecha_inicio);
        $fecha_fin_seg = strtotime($planeacion->fecha_fin);

        if($fecha_inicio_seg >= $fecha_fin_seg){
            $tiempo_transcurrido = '100.00';
        }else{
            $fecha_actual_seg = strtotime(date('Y-m-d'));
            if($fecha_actual_seg < $fecha_inicio_seg){
                $tiempo_transcurrido = '0.00';
            }else{
                if($fecha_actual_seg > $fecha_fin_seg){
                    $tiempo_transcurrido = '100.00';
                }else{
                    $diferencia_total = $fecha_fin_seg - $fecha_inicio_seg;
                    $diferencia_actual = $fecha_actual_seg - $fecha_inicio_seg;
                    $tiempo_transcurrido = $diferencia_total > 0 ? number_format(round((($diferencia_actual * 100) / $diferencia_total), 2), 2, '.', '') : number_format(round(0, 2), 2, '.', '');
                }
            }
        }

        if($total_cumplidos != 0)
          $division = $total_resultados > 0 ? (($total_cumplidos * 100) / $total_resultados) : 0;
        else
          $division = 0;

        $iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->all();

        $resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*', 'iniciativas.nombre AS res_nom', 'iniciativas.id_respuesta_objetivo'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND resultados_iniciativas.fecha >= '.$planeacion->fecha_inicio.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->asArray()->all();
        $total_buenos = 0;
        foreach ($resultados as $resultado) {
            if($resultado['resultado'] == '1'){
             $total_buenos++;
            }
        }



        return $this->render('reporte', [
            // DIAGNÓSTICO
            'usuario' => \Yii::$app->user->getIdentity(),
            'secciones' => $secciones,
            'diagnostico' => $diagnostico,
            'seccionesDataProvider' => $seccionesDataProvider,
            'area_1' => $area_1,
            'area_2' => $area_2,
            'area_3' => $area_3,
            'area_4' => $area_4,
            'area_5' => $area_5,
            'area_6' => $area_6,
            'area_7' => $area_7,
            'area_8' => $area_8,
            'area_9' => $area_9,
            'areas' => $areas,
            // ANÁLISIS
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
            // FODA
            'respFoda1DataProvider' => $respFoda1DataProvider,
            'respFoda2DataProvider' => $respFoda2DataProvider,
            'respFoda3DataProvider' => $respFoda3DataProvider,
            'respFoda4DataProvider' => $respFoda4DataProvider,
            'f_cont' => $f_cont,
            'o_cont' => $o_cont,
            'd_cont' => $d_cont,
            'a_cont' => $a_cont,
            // COMPETENCIAS
            'promesa' => $promesa,
            'areasDataProvider' => $areasDataProvider,
            // MISIÓN
            'mision' => $mision,
            'parametros' => $parametros,
            // PROPÓSITO
            'proposito' => $proposito,
            // VISIÓN
            'vision' => $vision,
            'cliente' => $cliente,
            'parametros_vision' => $parametros_vision,
            // MOTOR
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
            'indicador_principal' => $indicador_principal,
            // CANVAS FUTURO
            'area_1_cf' => $area_1_cf,
            'area_2_cf' => $area_2_cf,
            'area_3_cf' => $area_3_cf,
            'area_4_cf' => $area_4_cf,
            'area_5_cf' => $area_5_cf,
            'area_6_cf' => $area_6_cf,
            'area_7_cf' => $area_7_cf,
            'area_8_cf' => $area_8_cf,
            'area_9_cf' => $area_9_cf,
            // OBJETIVOS E
            'opciones_perspectivas_ordenadas' => $opciones_perspectivas_ordenadas,
            'objetivos_totales' => $objetivos_totales,
            // SEGUIMIENTO
            'objetivos' => $objetivos,
            'planeacion_meses' => $planeacion_meses,
            'usuarios' => $usuarios,
            'total_iniciativas' => $total_iniciativas,
            'cumplimiento_global' => number_format(round($division, 2), 2, '.', ''),
            'tiempo_transcurrido' => $tiempo_transcurrido,
            'iniciativas' => $iniciativas,
            'resultados' => $resultados,
            'porcentaje_total' => count($resultados) > 0 ? round((($total_buenos * 100) / count($resultados)), 2) : round(0, 2)
        ]);
    }

    public function actionReporteGeneral(){
      // DIAGNÓSTICO GENERAL
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
      $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
      $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
      $modeloSecciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC]);

      $seccionesDataProvider = new ActiveDataProvider([
        'query' => $modeloSecciones,
        'pagination' => false,
      ]);


      // CANVAS
      $area_1 = AreasCanvas::findOne('1');
      $area_2 = AreasCanvas::findOne('2');
      $area_3 = AreasCanvas::findOne('3');
      $area_4 = AreasCanvas::findOne('4');
      $area_5 = AreasCanvas::findOne('5');
      $area_6 = AreasCanvas::findOne('6');
      $area_7 = AreasCanvas::findOne('7');
      $area_8 = AreasCanvas::findOne('8');
      $area_9 = AreasCanvas::findOne('9');


      // ANÁLISIS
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


      // FODA
      $respuestasFoda = RespuestasFoda::find()->where('eliminado = 0')->orderBy(['id' => SORT_ASC])->all();

      $modeloRespuestas1 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestasFoda1DataProvider = new ActiveDataProvider([
        'query' => $modeloRespuestas1,
        'pagination' => false,
      ]);

      $modeloRespuestas2 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestasFoda2DataProvider = new ActiveDataProvider([
        'query' => $modeloRespuestas2,
        'pagination' => false,
      ]);

      $modeloRespuestas3 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestasFoda3DataProvider = new ActiveDataProvider([
        'query' => $modeloRespuestas3,
        'pagination' => false,
      ]);

      $modeloRespuestas4 = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND seleccionada = 1 AND eliminado = 0')->orderBy(['id' => SORT_ASC]);
      $respuestasFoda4DataProvider = new ActiveDataProvider([
        'query' => $modeloRespuestas4,
        'pagination' => false,
      ]);


      // COMPETENCIAS
      $promesa = PromesasMarca::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

      $areas_competencias = AreasCompetencias::find()->where('eliminado = 0');
      $areasDataProvider = new ActiveDataProvider([
        'query' => $areas_competencias,
        'pagination' => false,
      ]);


      // MISIÓN
      $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
      $parametros = ParametrosMision::findOne('1');


      // PROPÓSITO
      $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();


      // VISIÓN
      $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
      $parametros_vision = ParametrosVision::findOne('1');
      $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();


      // MOTOR
      $total = new Validaciones();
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


      /*CANVAS FUTURO*/
      $area_1_cf = AreasCanvasFuturo::findOne('1');
      $area_2_cf = AreasCanvasFuturo::findOne('2');
      $area_3_cf = AreasCanvasFuturo::findOne('3');
      $area_4_cf = AreasCanvasFuturo::findOne('4');
      $area_5_cf = AreasCanvasFuturo::findOne('5');
      $area_6_cf = AreasCanvasFuturo::findOne('6');
      $area_7_cf = AreasCanvasFuturo::findOne('7');
      $area_8_cf = AreasCanvasFuturo::findOne('8');
      $area_9_cf = AreasCanvasFuturo::findOne('9');


      // OBJETIVOS E
      $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
      $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
      $objetivos_totales = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();


      // SEGUIMIENTO
      $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();

      $params = array();

      foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
          $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
      }

      $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC])->all();

      $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

      $total_iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();

      $total_resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();
      $total_cumplidos = ResultadosIniciativas::find()->select(['resultados_iniciativas.*'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.resultado = 1 AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->count();

      $fecha_inicio_seg = strtotime($planeacion->fecha_inicio);
      $fecha_fin_seg = strtotime($planeacion->fecha_fin);

      if($fecha_inicio_seg >= $fecha_fin_seg){
          $tiempo_transcurrido = '100.00';
      }else{
          $fecha_actual_seg = strtotime(date('Y-m-d'));
          if($fecha_actual_seg < $fecha_inicio_seg){
              $tiempo_transcurrido = '0.00';
          }else{
              if($fecha_actual_seg > $fecha_fin_seg){
                  $tiempo_transcurrido = '100.00';
              }else{
                  $diferencia_total = $fecha_fin_seg - $fecha_inicio_seg;
                  $diferencia_actual = $fecha_actual_seg - $fecha_inicio_seg;
                  $tiempo_transcurrido = $diferencia_total > 0 ? number_format(round((($diferencia_actual * 100) / $diferencia_total), 2), 2, '.', '') : number_format(round(0, 2), 2, '.', '');
              }
          }
      }

      if($total_cumplidos != 0)
        $division = $total_resultados > 0 ? (($total_cumplidos * 100) / $total_resultados) : 0;
      else
        $division = 0;

      $iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->all();

      $resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*', 'iniciativas.nombre AS res_nom', 'iniciativas.id_respuesta_objetivo'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND resultados_iniciativas.fecha >= '.$planeacion->fecha_inicio.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->asArray()->all();
      $total_buenos = 0;
      foreach ($resultados as $resultado) {
          if($resultado['resultado'] == '1'){
           $total_buenos++;
          }
      }


      return $this->render('reporte_general', [
        // DIAGNÓSTICO
        'usuario' => \Yii::$app->user->getIdentity(),
        'secciones' => $secciones,
        'diagnostico' => $diagnostico,
        'seccionesDataProvider' => $seccionesDataProvider,
        // CANVAS
        'area_1' => $area_1,
        'area_2' => $area_2,
        'area_3' => $area_3,
        'area_4' => $area_4,
        'area_5' => $area_5,
        'area_6' => $area_6,
        'area_7' => $area_7,
        'area_8' => $area_8,
        'area_9' => $area_9,
        // ANÁLISIS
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
        // FODA
        'respuestasFoda' => $respuestasFoda,
        'respuestasFoda0DataProvider' => $respuestasFoda0DataProvider,
        'respuestasFoda1DataProvider' => $respuestasFoda1DataProvider,
        'respuestasFoda2DataProvider' => $respuestasFoda2DataProvider,
        'respuestasFoda3DataProvider' => $respuestasFoda3DataProvider,
        'respuestasFoda4DataProvider' => $respuestasFoda4DataProvider,
        // COMPETENCIAS
        'promesa' => $promesa,
        'areasDataProvider' => $areasDataProvider,
        // MISIÓN
        'mision' => $mision,
        'parametros' => $parametros,
        // PROPÓSITO
        'proposito' => $proposito,
        // VISIÓN
        'vision' => $vision,
        'cliente' => $cliente,
        'parametros_vision' => $parametros_vision,
        // MOTOR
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
        'indicador_principal' => $indicador_principal,
        // CANVAS FUTURO
        'area_1_cf' => $area_1_cf,
        'area_2_cf' => $area_2_cf,
        'area_3_cf' => $area_3_cf,
        'area_4_cf' => $area_4_cf,
        'area_5_cf' => $area_5_cf,
        'area_6_cf' => $area_6_cf,
        'area_7_cf' => $area_7_cf,
        'area_8_cf' => $area_8_cf,
        'area_9_cf' => $area_9_cf,
        // OBJETIVOS E
        'opciones_perspectivas_ordenadas' => $opciones_perspectivas_ordenadas,
        'objetivos_totales' => $objetivos_totales,
        // SEGUIMIENTO
        'objetivos' => $objetivos,
        'planeacion_meses' => $planeacion_meses,
        'usuarios' => $usuarios,
        'total_iniciativas' => $total_iniciativas,
        'cumplimiento_global' => number_format(round($division, 2), 2, '.', ''),
        'tiempo_transcurrido' => $tiempo_transcurrido,
        'iniciativas' => $iniciativas,
        'resultados' => $resultados,
        'porcentaje_total' => count($resultados) > 0 ? round((($total_buenos * 100) / count($resultados)), 2) : round(0, 2)
      ]);

    }

    public function actionObtenerDatosGraficas()
    {
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')
        ->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')
        ->where('respuestas_diagnostico.id_diagnostico = '.$_POST['id_diagnostico'].' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')
        ->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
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

    public function actionObtenerDatosGraficasCompet()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $competencias_detalle = array();
        $valores = array();

        $areas_competencias = AreasCompetencias::find()->where('eliminado = 0')->all();
        $competidores = Competidores::find()->where('id_planeacion = '.$planeacion->id.' AND nombre NOT LIKE "" AND eliminado = 0')->all();
        foreach ($areas_competencias as $area) {
            $competencias = Competencias::find()->where('id_planeacion = '.$planeacion->id.' AND tipo = '.$area->id.' AND eliminado = 0')->all();
            foreach ($competencias as $key_competencia => $competencia) {
                $detalle = array(
                    'id' => $competencia->id,
                    'nombre' => substr($area->nombre, 0, 1).($key_competencia + 1),
                    'empresa' => $competencia->cal_empresa,
                    'total_com' => count($competidores),
                );

                foreach ($competidores as $key_competidor => $competidor) {
                    $detalle['com_'.$key_competidor] = $competencia->{'cal_com_'.$competidor->orden};
                }

                $competencias_detalle[] = $detalle;
            }
        }

        $colores = array('#d87615', '#191919', '#ecc342', '#007bff');

        $valores[] = array(
            'key' => 'empresa',
            'label' => 'Tu empresa',
            'color' => $colores[0],
        );

        foreach ($competidores as $key_competidor => $competidor) {
            $valores[] = array(
                'key' => 'com_'.$key_competidor,
                'label' => $competidor->nombre,
                'color' => $colores[$key_competidor + 1],
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'valores' => $valores,
            'competencias' => $competencias_detalle,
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

    public function actionGenerarPdf(){
      // echo "<pre>";
      // print_r($_POST['contenido']);
      // exit;
      if($_POST['create_pdf'] == '1'){
        require_once $_SERVER['DOCUMENT_ROOT'].'/frontend/web/plugin/tcpdf/tcpdf.php';
        // echo "<pre>";
        // print_r('entró');

        // require_once Yii::$app->basePath.'/web/plugin/tcpdf/tcpdf.php';
      	// require_once('../web/plugin/tcpdf/tcpdf.php');

      	// $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        //
      	// $pdf->SetCreator(PDF_CREATOR);
      	// $pdf->SetAuthor('Miguel Caro');
      	// $pdf->SetTitle('Reporte general personal');
        //
      	// $pdf->setPrintHeader(false);
      	// $pdf->setPrintFooter(false);
      	// $pdf->SetMargins(20, 20, 20, false);
      	// $pdf->SetAutoPageBreak(true, 20);
      	// $pdf->SetFont('Helvetica', '', 10);
      	// $pdf->addPage();
        //
      	// $content = `
        //     <table cellspacing="0" cellpadding="0">
        //         <tbody><tr class="top">
        //             <td class="text-center texto-superior">
        //                 <b>Diagnóstico empresarial</b><br>
        //                 <p class="subtitulo_tipo mb-0">Reporte personal</p>
        //                 <p class="nombre_empresa mb-0">Correduria Publica 42 de Jalisco S.C. </p>
        //                 <table class="fechas_encabezado">
        //                     <tbody><tr>
        //                         <td class="text-left">Planeación de Enero-2020 al Diciembre-2020</td>
        //                         <td class="text-right">20 de mayo del 2020</td>
        //                     </tr>
        //                 </tbody></table>
        //             </td>
        //         </tr>
        //     </tbody></table>`;
        //
      	// // $content .= $_POST['contenido'];
        //
      	// $pdf->writeHTML($content, true, 0, true, 0);
        //
      	// $pdf->lastPage();
      	// $pdf->output('Reporte.pdf', 'I');

      }
    }
}
