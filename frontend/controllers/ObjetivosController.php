<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use common\models\SeccionesHiker;
use common\models\RespuestasMision;
use common\models\RespuestasVision;
use common\models\RespuestasAreasMotor;
use common\models\RespuestasFoda;
use common\models\Competencias;
use common\models\AreasCanvasFuturo;
use common\models\AreasCanvas;
use common\models\PerspectivasAnalisis;
use common\models\PerspectivasTipoEmpresa;
use common\models\RespuestasCanvasFuturo;
use common\models\RespuestasObjetivosFoda;
use common\models\RespuestasObjetivosCompetencias;
use common\models\RespuestasObjetivosCanvas;
use common\models\RespuestasObjetivos;
use common\models\ObjetivosPermitidos;
use common\models\RelacionesObjetivos;
use common\models\UsuariosClientes;
use common\models\PlaneacionMeses;
use common\models\ConfiguracionMeses;
use common\models\Iniciativas;
use common\models\ResultadosIniciativas;
use common\models\ObjetivosPlaneacionMeses;
use common\components\Validaciones;
use common\models\Planeaciones;
use common\models\Clientes;

use yii\db\Query;


class ObjetivosController extends Controller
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
                        'actions' => ['instrucciones', 'desarrollo', 'seleccionar-foda', 'agrupar-foda', 'seleccionar-competencias', 'seleccionar-canvas', 'obtener-selectores', 'obtener-selectores-canvas', 'obtener-respuestas-foda', 'agregar-objetivo', 'modificar-objetivos', 'seleccionar-objetivos', 'agrupar-formulados', 'definir-objetivos', 'mapa', 'asignacion', 'agregar-iniciativa', 'guardar-asignacion', 'obtener-reglas', 'guardar-reglas', 'borrar-iniciativa', 'calendario', 'seguimiento', 'guardar-seguimiento', 'guardar-calendario', 'agregar-resultado', 'borrar-resultado', 'resumen-seguimiento', 'obtener-iniciativas', 'resumen-objetivos', 'obtener-objetivos', 'reporte', 'sig-seccion'],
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

        if ($total->canvasFuturo(2) == true) {
          $seccion = SeccionesHiker::findOne('12');

          return $this->render('instrucciones', [
              'seccion' => $seccion,
          ]);
        } else {
          return $this->redirect(['/canvas-futuro/instrucciones']);
        }
    }

    public function actionDesarrollo($regresar = '1')
    {
      $total = new Validaciones();

      if ($total->canvasFuturo(2) == true) {
        $id_usuario = \Yii::$app->user->getIdentity()->id;
        $bandera = $total->objetivos(2);
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $tipo_cliente = \Yii::$app->user->getIdentity();

        $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
        $motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' AND id_area = 0 AND eliminado = 0')->one();

        /* Datos para Seleccion y Agrupacion */

            $fortalezas = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND contenido != "" AND id_area_foda = 1 AND seleccionada = 1 AND eliminado = 0')->all();
            $oportunidades = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND contenido != "" AND id_area_foda = 2 AND seleccionada = 1 AND eliminado = 0')->all();
            $debilidades = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND contenido != "" AND id_area_foda = 3 AND seleccionada = 1 AND eliminado = 0')->all();
            $amenazas = RespuestasFoda::find()->where('id_planeacion = '.$planeacion->id.' AND contenido != "" AND id_area_foda = 4 AND seleccionada = 1 AND eliminado = 0')->all();

            $competenciasArriba = Competencias::find()->where('id_planeacion = '.$planeacion->id.' AND importancia > 3 AND cal_empresa > 3 AND descripcion != "" AND eliminado = 0')->orderBy(['tipo' => SORT_ASC]);
            $arribaDataProvider = new ActiveDataProvider([
                'query' => $competenciasArriba,
                'pagination' => false,
            ]);

            $competenciasAbajo = Competencias::find()->where('id_planeacion = '.$planeacion->id.' AND importancia > 3 AND cal_empresa < 3 AND descripcion != "" AND eliminado = 0')->orderBy(['tipo' => SORT_ASC]);
            $abajoDataProvider = new ActiveDataProvider([
                'query' => $competenciasAbajo,
                'pagination' => false,
            ]);

            $area_1 = AreasCanvasFuturo::findOne('1');
            $area_2 = AreasCanvasFuturo::findOne('2');
            $area_3 = AreasCanvasFuturo::findOne('3');
            $area_4 = AreasCanvasFuturo::findOne('4');
            $area_5 = AreasCanvasFuturo::findOne('5');
            $area_6 = AreasCanvasFuturo::findOne('6');
            $area_7 = AreasCanvasFuturo::findOne('7');
            $area_8 = AreasCanvasFuturo::findOne('8');
            $area_9 = AreasCanvasFuturo::findOne('9');

            $fortalezas_elegidas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND id_respuesta_foda != 0 AND eliminado = 0')->all();
            $debilidades_elegidas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND id_respuesta_foda != 0 AND eliminado = 0')->all();
            $oportunidades_elegidas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND id_respuesta_foda != 0 AND eliminado = 0')->all();
            $amenazas_elegidas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND id_respuesta_foda != 0 AND eliminado = 0')->all();

            $fortalezas_nuevas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 1 AND id_respuesta_foda = 0 AND eliminado = 0')->all();
            $debilidades_nuevas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 3 AND id_respuesta_foda = 0 AND eliminado = 0')->all();
            $oportunidades_nuevas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 2 AND id_respuesta_foda = 0 AND eliminado = 0')->all();
            $amenazas_nuevas = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = 4 AND id_respuesta_foda = 0 AND eliminado = 0')->all();

            $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();
            $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->orderBy(['nombre' => SORT_ASC])->all();

            $colores_fortalezas = array('check_fortaleza_rojo', 'check_fortaleza_amarillo', 'check_fortaleza_verde', 'check_fortaleza_azul', 'check_fortaleza_rey', 'check_fortaleza_morado', 'check_fortaleza_fiusha', 'check_fortaleza_naranja');
            $colores_debilidades = array('check_debilidad_rojo', 'check_debilidad_amarillo', 'check_debilidad_verde', 'check_debilidad_azul', 'check_debilidad_rey', 'check_debilidad_morado', 'check_debilidad_fiusha', 'check_debilidad_naranja');
            $colores_oportunidades = array('check_oportunidad_rojo', 'check_oportunidad_amarillo', 'check_oportunidad_verde', 'check_oportunidad_azul', 'check_oportunidad_rey', 'check_oportunidad_morado', 'check_oportunidad_fiusha', 'check_oportunidad_naranja');
            $colores_amenazas = array('check_amenaza_rojo', 'check_amenaza_amarillo', 'check_amenaza_verde', 'check_amenaza_azul', 'check_amenaza_rey', 'check_amenaza_morado', 'check_amenaza_fiusha', 'check_amenaza_naranja');

        /* Datos para Seleccion y Agrupacion */

        /* Datos para Formular Objetivos */

            $objetivos_trabajados_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_par = 0 AND eliminado = 0')->all();
            $objetivos_trabajados_competencias = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
            $objetivos_trabajados_canvas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();

            $objetivos_nuevos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND eliminado = 0')->all();
            //$objetivos_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' and eliminado = 0');
            $objetivos_trabajados = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia != 0 AND id_usuario = '.$id_usuario.' AND eliminado = 0')->all();
            $cont_obj_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = -2')->all();

            // echo "<pre>";
            // print_r($planeacion);
            // exit();
            if(count($objetivos_trabajados) < count($cont_obj_foda)){
                if(count($objetivos_trabajados) == 0) {
                    $objetivos_trabajados = $cont_obj_foda;

                    foreach($objetivos_trabajados as $key => $value){
                        $value->tipo_procedencia = 3;
                    }
                }else{
                    foreach($objetivos_trabajados as $key => $obj_trb){
                        foreach($cont_obj_foda as $key2 => $obj_fda){
                            if($obj_fda->id_respuesta_procedencia == $obj_trb->id_respuesta_procedencia){
                                $obj_fda = $obj_trb;
                            }else{
                                $obj_fda->tipo_procedencia = 3;
                            }
                        }
                    }
                    $objetivos_trabajados = $cont_obj_foda;
                }
            }



            $objetivos_nuevos_listos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND objetivo != "" AND eliminado = 0')->all();
            $objetivos_trabajados_listos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia != 0 AND objetivo != "" AND eliminado = 0')->all();

            $colores_objetivos = array('check_objetivo_rojo', 'check_objetivo_amarillo', 'check_objetivo_verde', 'check_objetivo_azul', 'check_objetivo_rey', 'check_objetivo_morado', 'check_objetivo_fiusha', 'check_objetivo_naranja');
            $objetivos_elegidos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_padre = 0 AND seleccionado = 1 AND eliminado = 0')->all();
            $objetivos_nuevos_agrupados = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_padre != 0 AND eliminado = 0')->all();
            $objetivos_totales = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
            $objetivos_permitidos = ObjetivosPermitidos::findOne('1');

        /* Datos para Formular Objetivos */

        /* Datos para Mapa Estratégico */

            $relaciones_objetivos = RelacionesObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
            $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();

        /* Datos para Mapa Estratégico */

        return $this->render('desarrollo', [
            'regresar' => $regresar,
            'mision' => $mision,
            'vision' => $vision,
            'motor' => $motor,
            'fortalezas' => $fortalezas,
            'oportunidades' => $oportunidades,
            'debilidades' => $debilidades,
            'amenazas' => $amenazas,
            'arribaDataProvider' => $arribaDataProvider,
            'abajoDataProvider' => $abajoDataProvider,
            'area_1' => $area_1,
            'area_2' => $area_2,
            'area_3' => $area_3,
            'area_4' => $area_4,
            'area_5' => $area_5,
            'area_6' => $area_6,
            'area_7' => $area_7,
            'area_8' => $area_8,
            'area_9' => $area_9,
            'fortalezas_elegidas' => $fortalezas_elegidas,
            'debilidades_elegidas' => $debilidades_elegidas,
            'oportunidades_elegidas' => $oportunidades_elegidas,
            'amenazas_elegidas' => $amenazas_elegidas,
            'fortalezas_nuevas' => $fortalezas_nuevas,
            'debilidades_nuevas' => $debilidades_nuevas,
            'oportunidades_nuevas' => $oportunidades_nuevas,
            'amenazas_nuevas' => $amenazas_nuevas,
            'opciones_canvas' => $opciones_canvas,
            'opciones_perspectivas' => $opciones_perspectivas,
            'colores_fortalezas' => $colores_fortalezas,
            'colores_debilidades' => $colores_debilidades,
            'colores_oportunidades' => $colores_oportunidades,
            'colores_amenazas' => $colores_amenazas,
            'objetivos_nuevos' => $objetivos_nuevos,
            'objetivos_trabajados' => $objetivos_trabajados,
            'objetivos_trabajados_foda' => $objetivos_trabajados_foda,
            'objetivos_trabajados_competencias' => $objetivos_trabajados_competencias,
            'objetivos_trabajados_canvas' => $objetivos_trabajados_canvas,
            'objetivos_nuevos_listos' => $objetivos_nuevos_listos,
            'objetivos_trabajados_listos' => $objetivos_trabajados_listos,
            'colores_objetivos' => $colores_objetivos,
            'objetivos_elegidos' => $objetivos_elegidos,
            'objetivos_nuevos_agrupados' => $objetivos_nuevos_agrupados,
            'objetivos_totales' => $objetivos_totales,
            'objetivos_permitidos' => $objetivos_permitidos,
            'opciones_perspectivas_ordenadas' => $opciones_perspectivas_ordenadas,
            'relaciones_objetivos' => $relaciones_objetivos,
            'bandera' => $bandera,
            'tipo_cliente' => $tipo_cliente->id_tipo_cliente,
        ]);
      } else {
        return $this->redirect(['/canvas-futuro/instrucciones']);
      }

    }

    public function actionSeleccionarFoda()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $id_usuario = \Yii::$app->user->getIdentity()->id;
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //Eliminar los objetivos posteriores de todos los objetivos foda individuales
            $respuestas_eliminar_temporal_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda != 0 AND eliminado = 0')->all();
            foreach ($respuestas_eliminar_temporal_foda as $respuesta_eliminar_temporal_foda) {
              // **** regresar este
                RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_foda->id.' AND eliminado = 0');
                //Dui
                /*$respuesta_objetivo_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_foda->id.' AND eliminado = 0')->one();
                if($respuesta_objetivo_foda){
                    $respuesta_objetivo_foda->eliminado = 1;
                    $respuesta_objetivo_foda->save(false);
                }*/
            }


            //Eliminar todos los objetivos foda padres
            // **** regresar este
            RespuestasObjetivosFoda::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda != 0 AND eliminado = 0');
            // echo "<pre>";
            // print_r($_POST['id_area_foda']);
            // exit;
            if(isset($_POST['elementos'])){
                foreach ($_POST['elementos'] as $id_respuesta) {

                    //****----
                    $respuesta_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_foda = '.$id_respuesta)->one();
                    if($respuesta_foda){
                        $respuesta_foda->eliminado = 0;
                        $respuesta_foda->save(false);

                        //Regresamos a la vida el objetivo siguiente de la respuesta foda solo si es un individual
                        if($respuesta_foda->id_par == '0'){
                          // exit;
                            //Dui
                            // **** regresar este
                            RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1');
                            /*$respuesta_objetivo_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND id_usuario = '.$id_usuario.' AND eliminado = 1')->one();
                            if ($respuesta_objetivo_foda) {
                                $respuesta_objetivo_foda->eliminado = 0;
                                $respuesta_objetivo_foda->save(false);
                            }else{
                                $respuesta_existente = RespuestasFoda::findOne($id_respuesta);

                                $respuesta_objetivo_foda = new RespuestasObjetivos();
                                $respuesta_objetivo_foda->id_planeacion = $planeacion->id;
                                $respuesta_objetivo_foda->tipo_procedencia = -2;
                                $respuesta_objetivo_foda->id_respuesta_procedencia = $respuesta_foda->id;
                                $respuesta_objetivo_foda->id_area_canvas = $respuesta_existente->id_area_canvas;;
                                $respuesta_objetivo_foda->id_perspectiva = $respuesta_existente->id_perspectiva;
                                $respuesta_objetivo_foda->eliminado = 0;
                                $respuesta_objetivo_foda->save(false);
                            }*/
                        }else{
                            $respuesta_hermana_foda = RespuestasObjetivosFoda::findOne($respuesta_foda->id_par);
                            if(!in_array($respuesta_hermana_foda->id_respuesta_foda, $_POST['elementos'])){

                                RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1');
                                //Dui
                                /*$respuesta_objetivo_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND id_usuario = '.$id_usuario.' AND eliminado = 1')->one();
                                if ($respuesta_objetivo_foda) {
                                    $respuesta_objetivo_foda->eliminado = 0;
                                    $respuesta_objetivo_foda->save(false);
                                } else {
                                    $respuesta_existente = RespuestasFoda::findOne($id_respuesta);

                                    $respuesta_objetivo_foda = new RespuestasObjetivos();
                                    $respuesta_objetivo_foda->id_planeacion = $planeacion->id;
                                    $respuesta_objetivo_foda->tipo_procedencia = -2;
                                    $respuesta_objetivo_foda->id_respuesta_procedencia = $respuesta_foda->id;
                                    $respuesta_objetivo_foda->id_area_canvas = $respuesta_existente->id_area_canvas;;
                                    $respuesta_objetivo_foda->id_perspectiva = $respuesta_existente->id_perspectiva;
                                    $respuesta_objetivo_foda->eliminado = 0;
                                    $respuesta_objetivo_foda->save(false);
                                }*/
                            }
                        }
                    }else{
                        $respuesta_existente = RespuestasFoda::find()->where('id = '.$id_respuesta.' AND id_planeacion = '.$planeacion->id.' AND eliminado = 0 AND seleccionada = 1')->one();

                        $respuesta_foda = new RespuestasObjetivosFoda();
                        $respuesta_foda->id_planeacion = $planeacion->id;
                        $respuesta_foda->id_respuesta_foda = $id_respuesta;
                        $respuesta_foda->id_area_foda = $respuesta_existente->id_area_foda;
                        $respuesta_foda->id_area_canvas = $respuesta_existente->id_area_canvas;
                        $respuesta_foda->id_perspectiva = $respuesta_existente->id_perspectiva;
                        $respuesta_foda->id_par = 0;
                        $respuesta_foda->id_padre = 0;
                        $respuesta_foda->nombre = $respuesta_existente->contenido;
                        $respuesta_foda->accion = '';
                        $respuesta_foda->eliminado = 0;
                        // echo "<pre>";
                        // print_r($respuesta_existente);
                        // exit;
                        $respuesta_foda->save(false);

                        //Agregamos a la nueva tabla

                        //Dui
                        /*$respuesta_objetivo_foda = new RespuestasObjetivos();
                        $respuesta_objetivo_foda->id_planeacion = $planeacion->id;
                        $respuesta_objetivo_foda->tipo_procedencia = -2;
                        $respuesta_objetivo_foda->id_respuesta_procedencia = $respuesta_foda->id;
                        $respuesta_objetivo_foda->id_area_canvas = $respuesta_existente->id_area_canvas;;
                        $respuesta_objetivo_foda->id_perspectiva = $respuesta_existente->id_perspectiva;
                        $respuesta_objetivo_foda->eliminado = 0;
                        $respuesta_objetivo_foda->save(false);*/
                    }
                }
            }

            //Retirar el id_par y el id_padre de las fusiones de los eliminados
            $respuestas_revisar_temporal_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda != 0 AND eliminado = 1')->all();
            foreach ($respuestas_revisar_temporal_foda as $respuesta_revisar_temporal_foda) {

                //Aqui se retira el id_padre de los nacientes de fusiones y de los objetivos posteriores que representas estas fusiones
                if($respuesta_revisar_temporal_foda->id_par != 0){
                    $respuesta_hija_temporal_foda = RespuestasObjetivosFoda::find()->where('id_padre = '.$respuesta_revisar_temporal_foda->id.' AND eliminado = 0')->one();
                    if(!$respuesta_hija_temporal_foda){
                        $respuesta_hija_temporal_foda = RespuestasObjetivosFoda::find()->where('id_padre = '.$respuesta_revisar_temporal_foda->id_par.' AND eliminado = 0')->one();
                        if($respuesta_hija_temporal_foda){
                            $respuesta_hija_temporal_foda->id_padre = 0;
                            $respuesta_hija_temporal_foda->eliminado = 1;
                            $respuesta_hija_temporal_foda->save(false);

                            //Borrar respuesta de objetivos
                            RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_hija_temporal_foda->id.' AND eliminado = 0');
                            //Dui
                            /*$respuesta_hija_objetivo = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_hija_temporal_foda->id.' AND eliminado = 0')->one();
                            $respuesta_hija_objetivo->eliminado = 1;
                            $respuesta_hija_objetivo->save(false);*/
                        }
                    }else{
                        $respuesta_hija_temporal_foda->id_padre = 0;
                        $respuesta_hija_temporal_foda->eliminado = 1;
                        $respuesta_hija_temporal_foda->save(false);

                        //Borrar respuesta de objetivos
                        RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_hija_temporal_foda->id.' AND eliminado = 0');
                        //Dui
                        /*$respuesta_hija_objetivo = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_hija_temporal_foda->id.' AND eliminado = 0')->one();
                        $respuesta_hija_objetivo->eliminado = 1;
                        $respuesta_hija_objetivo->save(false);*/
                    }
                }

                //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                $respuesta_par_temporal_foda = RespuestasObjetivosFoda::findOne($respuesta_revisar_temporal_foda->id_par);
                if($respuesta_par_temporal_foda){
                    $respuesta_par_temporal_foda->id_par = 0;
                    $respuesta_par_temporal_foda->save(false);
                }
                $respuesta_revisar_temporal_foda->id_par = 0;
                $respuesta_revisar_temporal_foda->save(false);
            }



            //Se debe eliminar los objetivos nacientes de fusiones de objetivos posteriores a eliminar
            $respuestas_revisar_temporal_foda_completo = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND eliminado = 1')->all();
            foreach ($respuestas_revisar_temporal_foda_completo as $respuesta_revisar_temporal_foda_completo) {
                //Dui
                $respuestas_objetivos_eliminar = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_revisar_temporal_foda_completo->id)->all();
                foreach ($respuestas_objetivos_eliminar as $respuesta_objetivo_eliminar) {
                    if($respuesta_objetivo_eliminar){
                        $respuesta_objetivo_eliminar->seleccionado = 0;
                        $respuesta_objetivo_eliminar->eliminado = 1;
                        $respuesta_objetivo_eliminar->save(false);

                        if($respuesta_objetivo_eliminar->id_par != 0){
                            $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id.' AND eliminado = 0')->one();
                            if(!$respuesta_hija_temporal_objetivo){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id_par.' AND eliminado = 0')->one();
                                if($respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }else{
                                $respuesta_hija_temporal_objetivo->id_padre = 0;
                                $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                $respuesta_hija_temporal_objetivo->eliminado = 1;
                                $respuesta_hija_temporal_objetivo->save(false);
                            }
                        }

                        //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                        $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_eliminar->id_par);
                        if($respuesta_par_temporal){
                            $respuesta_par_temporal->id_par = 0;
                            $respuesta_par_temporal->save(false);
                        }
                        $respuesta_objetivo_eliminar->id_par = 0;
                        $respuesta_objetivo_eliminar->save(false);
                    }
                }
            }

        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionAgruparFoda()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //Eliminar de las secciones siguientes las respuestas foda nacidas de fusiones
            $respuestas_eliminar_temporal_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND eliminado = 0')->all();
            foreach ($respuestas_eliminar_temporal_foda as $respuesta_eliminar_temporal_foda) {
                RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_foda->id.' AND eliminado = 0');
                //Dui
                /*$respuesta_objetivo_foda_1 = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_foda->id.' AND eliminado = 0')->one();
                if($respuesta_objetivo_foda_1){
                    $respuesta_objetivo_foda_1->eliminado = 1;
                    $respuesta_objetivo_foda_1->save(false);

                    //Revisar si aqui conviene eliminar a las posibles hijas
                }*/
            }

            //Deseliminar de las secciones siguientes las respuestas nacidas de foda padres
            $respuestas_deseliminar_temporal_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda != 0 AND eliminado = 0')->all();
            foreach ($respuestas_deseliminar_temporal_foda as $respuesta_deseliminar_temporal_foda) {
                RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_deseliminar_temporal_foda->id.' AND eliminado = 1');
                //Dui
                /*$respuesta_objetivo_foda_2 = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_deseliminar_temporal_foda->id.' AND eliminado = 1')->one();
                if($respuesta_objetivo_foda_2){
                    $respuesta_objetivo_foda_2->eliminado = 0;
                    $respuesta_objetivo_foda_2->save(false);
                }*/
            }

            //A todas las respuestas foda padres les quitamos el id_par
            RespuestasObjetivosFoda::updateAll(['id_par' => 0], 'id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda != 0 AND eliminado = 0');

            //Eliminamos todas las respuestas foda nacientes de fusiones
            RespuestasObjetivosFoda::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND eliminado = 0');

            if(isset($_POST['involucrados'])){
                foreach ($_POST['involucrados'] as $key_union => $ids_involucrados) {
                    $ids_involucrados_sep = explode('_', $ids_involucrados);

                    //Agregamos el id_par a la primera respuesta foda hermana
                    $respuesta_editar_foda_1 = RespuestasObjetivosFoda::findOne($ids_involucrados_sep[0]);
                    $respuesta_editar_foda_1->id_par = $ids_involucrados_sep[1];
                    $respuesta_editar_foda_1->save(false);

                    //Eliminamos la respuesta objetivo siguiente naciente de la respuesta foda
                    //Dui
                    $respuestas_objetivos_foda_1 = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_editar_foda_1->id.' AND eliminado = 0')->all();
                    foreach ($respuestas_objetivos_foda_1 as $respuesta_objetivo_foda_1) {
                        if($respuesta_objetivo_foda_1){
                            $respuesta_objetivo_foda_1->seleccionado = 0;
                            $respuesta_objetivo_foda_1->eliminado = 1;
                            $respuesta_objetivo_foda_1->save(false);

                            //Eliminar y desligar a las posibles hijas de este objetivo padre
                            if($respuesta_objetivo_foda_1->id_par != 0){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_foda_1->id.' AND eliminado = 0')->one();
                                if(!$respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_foda_1->id_par.' AND eliminado = 0')->one();
                                    if($respuesta_hija_temporal_objetivo){
                                        $respuesta_hija_temporal_objetivo->id_padre = 0;
                                        $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                        $respuesta_hija_temporal_objetivo->eliminado = 1;
                                        $respuesta_hija_temporal_objetivo->save(false);
                                    }
                                }else{
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }

                            //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                            $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_foda_1->id_par);
                            if($respuesta_par_temporal){
                                $respuesta_par_temporal->id_par = 0;
                                $respuesta_par_temporal->save(false);
                            }
                            $respuesta_objetivo_foda_1->id_par = 0;
                            $respuesta_objetivo_foda_1->save(false);
                        }
                    }

                    //Agregamos el id_par a la segunda respuesta foda hermana
                    $respuesta_editar_foda_2 = RespuestasObjetivosFoda::findOne($ids_involucrados_sep[1]);
                    $respuesta_editar_foda_2->id_par = $ids_involucrados_sep[0];
                    $respuesta_editar_foda_2->save(false);

                    //Eliminamos la respuesta objetivo siguiente naciente de la respuesta foda
                    //Dui
                    $respuestas_objetivos_foda_2 = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_editar_foda_2->id.' AND eliminado = 0')->all();
                    foreach ($respuestas_objetivos_foda_2 as $respuesta_objetivo_foda_2) {
                        if($respuesta_objetivo_foda_2){
                            $respuesta_objetivo_foda_2->seleccionado = 0;
                            $respuesta_objetivo_foda_2->eliminado = 1;
                            $respuesta_objetivo_foda_2->save(false);

                            //Eliminar y desligar a las posibles hijas de este objetivo padre
                            if($respuesta_objetivo_foda_2->id_par != 0){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_foda_2->id.' AND eliminado = 0')->one();
                                if(!$respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_foda_2->id_par.' AND eliminado = 0')->one();
                                    if($respuesta_hija_temporal_objetivo){
                                        $respuesta_hija_temporal_objetivo->id_padre = 0;
                                        $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                        $respuesta_hija_temporal_objetivo->eliminado = 1;
                                        $respuesta_hija_temporal_objetivo->save(false);
                                    }
                                }else{
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }

                            //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                            $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_foda_2->id_par);
                            if($respuesta_par_temporal){
                                $respuesta_par_temporal->id_par = 0;
                                $respuesta_par_temporal->save(false);
                            }
                            $respuesta_objetivo_foda_2->id_par = 0;
                            $respuesta_objetivo_foda_2->save(false);
                        }
                    }

                    $respuesta_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND id_padre = '.$ids_involucrados_sep[0])->one();
                    if(!$respuesta_foda){
                        $respuesta_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND id_padre = '.$ids_involucrados_sep[1])->one();
                        if(!$respuesta_foda){
                            $respuesta_foda = new RespuestasObjetivosFoda();
                            //Dui
                            /*$respuesta_foda = new RespuestasObjetivosFoda();

                            //Agregamos a la nueva tabla

                            $respuesta_objetivo_foda = new RespuestasObjetivos();
                            $respuesta_objetivo_foda->id_planeacion = $planeacion->id;
                            $respuesta_objetivo_foda->tipo_procedencia = 3;*/
                        }else{
                           //Reagregamos a la nueva tabla
                            RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1');
                            //Dui
                            /*$respuesta_objetivo_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1')->one();
                            $respuesta_objetivo_foda->eliminado = 0;
                            $respuesta_objetivo_foda->save(false);*/
                        }
                    }else{
                        //Reagregamos a la nueva tabla
                        RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1');
                        //Dui
                        /*$respuesta_objetivo_foda = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_foda->id.' AND eliminado = 1')->one();
                        $respuesta_objetivo_foda->eliminado = 0;
                        $respuesta_objetivo_foda->save(false);*/
                    }


                    $respuesta_foda->id_planeacion = $planeacion->id;
                    $respuesta_foda->id_respuesta_foda = 0;
                    $respuesta_foda->id_area_foda = $_POST['id_area_foda'];
                    $respuesta_foda->id_area_canvas = $_POST['id_area_canvas'][$key_union];
                    $respuesta_foda->id_perspectiva = $_POST['id_perspectiva'][$key_union];
                    $respuesta_foda->id_par = 0;
                    $respuesta_foda->id_padre = $ids_involucrados_sep[0];
                    $respuesta_foda->nombre = $_POST['nombre'][$key_union];
                    $respuesta_foda->accion = '';
                    $respuesta_foda->eliminado = 0;
                    $respuesta_foda->save(false);

                    //Dui
                    /*$respuesta_objetivo_foda->id_respuesta_procedencia = $respuesta_foda->id;
                    $respuesta_objetivo_foda->id_area_canvas = $_POST['id_area_canvas'][$key_union];
                    $respuesta_objetivo_foda->id_perspectiva = $_POST['id_perspectiva'][$key_union];
                    $respuesta_objetivo_foda->id_padre = 0;
                    $respuesta_objetivo_foda->id_par = 0;
                    $respuesta_objetivo_foda->seleccionado = $respuesta_objetivo_foda->seleccionado == 1 ? 1 : 0;
                    $respuesta_objetivo_foda->eliminado = 0;
                    $respuesta_objetivo_foda->save(false);*/

                }
            }


            //Se agrega la accion a las respuestas foda unicas ya sean padres o fusiones
            if(isset($_POST['id_referencia'])){
                foreach ($_POST['id_referencia'] as $key_accion => $id_accion) {
                    $id_accion_sep = explode('_', $id_accion);
                    if(count($id_accion_sep) > 1){
                        $respuesta_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND id_padre = '.$id_accion_sep[0])->one();
                        if(!$respuesta_foda){
                            $respuesta_foda = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND id_respuesta_foda = 0 AND id_padre = '.$id_accion_sep[1])->one();
                        }
                    }else{
                        $respuesta_foda = RespuestasObjetivosFoda::findOne($id_accion_sep[0]);
                    }

                    $respuesta_foda->accion = $_POST['accion'][$key_accion];
                    $respuesta_foda->save(false);
                }
            }

            //Se debe eliminar los objetivos nacientes de fusiones de objetivos posteriores a eliminar
            $respuestas_revisar_temporal_foda_completo = RespuestasObjetivosFoda::find()->where('id_planeacion = '.$planeacion->id.' AND id_area_foda = '.$_POST['id_area_foda'].' AND eliminado = 1')->all();
            foreach ($respuestas_revisar_temporal_foda_completo as $respuesta_revisar_temporal_foda_completo) {
                $respuestas_objetivos_eliminar = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$respuesta_revisar_temporal_foda_completo->id)->all();
                foreach ($respuestas_objetivos_eliminar as $respuesta_objetivo_eliminar) {
                    if($respuesta_objetivo_eliminar){
                        $respuesta_objetivo_eliminar->seleccionado = 0;
                        $respuesta_objetivo_eliminar->eliminado = 1;
                        $respuesta_objetivo_eliminar->save(false);

                        if($respuesta_objetivo_eliminar->id_par != 0){
                            $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id.' AND eliminado = 0')->one();
                            if(!$respuesta_hija_temporal_objetivo){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id_par.' AND eliminado = 0')->one();
                                if($respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }else{
                                $respuesta_hija_temporal_objetivo->id_padre = 0;
                                $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                $respuesta_hija_temporal_objetivo->eliminado = 1;
                                $respuesta_hija_temporal_objetivo->save(false);
                            }
                        }

                        //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                        $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_eliminar->id_par);
                        if($respuesta_par_temporal){
                            $respuesta_par_temporal->id_par = 0;
                            $respuesta_par_temporal->save(false);
                        }
                        $respuesta_objetivo_eliminar->id_par = 0;
                        $respuesta_objetivo_eliminar->save(false);
                    }
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionSeleccionarCompetencias()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){

            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //Eliminar los objetivos posteriores de todos los objetivos de competencias
            $respuestas_eliminar_temporal_competencias = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
            foreach ($respuestas_eliminar_temporal_competencias as $respuesta_eliminar_temporal_competencia) {
                RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_competencia->id.' AND eliminado = 0');
                //Dui
                /*$respuesta_objetivo_competencia = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_competencia->id.' AND eliminado = 0')->one();
                if($respuesta_objetivo_competencia){
                    $respuesta_objetivo_competencia->eliminado = 1;
                    $respuesta_objetivo_competencia->save(false);
                }*/
            }

            //Eliminar todos los objetivos de competencias padres
            RespuestasObjetivosCompetencias::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND eliminado = 0');
            if(isset($_POST['competencias'])){
                foreach ($_POST['competencias'] as $posicion => $id_competencia) {
                    $respuesta_competencia = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.$planeacion->id.' AND id_competencia = '.$id_competencia)->one();
                    if($respuesta_competencia){
                        $respuesta_competencia->id_area_canvas = $_POST['id_canvas'][$posicion];
                        $respuesta_competencia->id_perspectiva = $_POST['id_perspectiva'][$posicion];
                        $respuesta_competencia->eliminado = 0;
                        $respuesta_competencia->save(false);

                        //Reagregamos a la nueva tabla
                        RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$respuesta_competencia->id.' AND eliminado = 1');
                        //Dui
                        /*$respuesta_objetivo_competencia = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$respuesta_competencia->id.' AND eliminado = 1')->one();
                        $respuesta_objetivo_competencia->eliminado = 0;
                        $respuesta_objetivo_competencia->save(false);*/
                    }else{
                        $respuesta_competencia = new RespuestasObjetivosCompetencias();
                        $respuesta_competencia->id_planeacion = $planeacion->id;
                        $respuesta_competencia->id_competencia = $id_competencia;
                        $respuesta_competencia->id_area_canvas = $_POST['id_canvas'][$posicion];
                        $respuesta_competencia->id_perspectiva = $_POST['id_perspectiva'][$posicion];
                        $respuesta_competencia->eliminado = 0;
                        $respuesta_competencia->save(false);

                        //Agregamos a la nueva tabla
                        //Dui
                        /*$respuesta_objetivo_competencia = new RespuestasObjetivos();
                        $respuesta_objetivo_competencia->id_planeacion = $planeacion->id;
                        $respuesta_objetivo_competencia->tipo_procedencia = 2;
                        $respuesta_objetivo_competencia->id_respuesta_procedencia = $respuesta_competencia->id;
                        $respuesta_objetivo_competencia->id_area_canvas = $_POST['id_canvas'][$posicion];
                        $respuesta_objetivo_competencia->id_perspectiva = $_POST['id_perspectiva'][$posicion];
                        $respuesta_objetivo_competencia->eliminado = 0;
                        $respuesta_objetivo_competencia->save(false);*/
                    }
                }
            }

            //Se debe eliminar los objetivos nacientes de fusiones de objetivos posteriores a eliminar
            $respuestas_revisar_temporal_competencias_completo = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 1')->all();
            foreach ($respuestas_revisar_temporal_competencias_completo as $respuesta_revisar_temporal_competencia_completo) {
                //Dui
                $respuestas_objetivos_eliminar = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$respuesta_revisar_temporal_competencia_completo->id)->all();
                foreach ($respuestas_objetivos_eliminar as $respuesta_objetivo_eliminar) {
                    if($respuesta_objetivo_eliminar){
                        $respuesta_objetivo_eliminar->seleccionado = 0;
                        $respuesta_objetivo_eliminar->eliminado = 1;
                        $respuesta_objetivo_eliminar->save(false);

                        if($respuesta_objetivo_eliminar->id_par != 0){
                            $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id.' AND eliminado = 0')->one();
                            if(!$respuesta_hija_temporal_objetivo){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id_par.' AND eliminado = 0')->one();
                                if($respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }else{
                                $respuesta_hija_temporal_objetivo->id_padre = 0;
                                $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                $respuesta_hija_temporal_objetivo->eliminado = 1;
                                $respuesta_hija_temporal_objetivo->save(false);
                            }
                        }

                        //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                        $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_eliminar->id_par);
                        if($respuesta_par_temporal){
                            $respuesta_par_temporal->id_par = 0;
                            $respuesta_par_temporal->save(false);
                        }
                        $respuesta_objetivo_eliminar->id_par = 0;
                        $respuesta_objetivo_eliminar->save(false);
                    }
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionSeleccionarCanvas()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){

            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //Eliminar los objetivos posteriores de todos los objetivos canvas individuales
            $respuestas_eliminar_temporal_canvas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
            foreach ($respuestas_eliminar_temporal_canvas as $respuesta_eliminar_temporal_canvas) {
              // *********** HABILITAR ESTE
                RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_canvas->id.' AND eliminado = 0');



                /*$respuesta_objetivo_canvas = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_eliminar_temporal_canvas->id.' AND eliminado = 0')->one();
                if($respuesta_objetivo_canvas){
                    $respuesta_objetivo_canvas->eliminado = 1;
                    $respuesta_objetivo_canvas->save(false);
                }*/
            }

            // echo "<pre>";
            // print_r($_POST['canvas_futuro']);
            // exit;
            //Eliminar todos los objetivos canvas padres

            // *********** HABILITAR ESTE
            RespuestasObjetivosCanvas::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND eliminado = 0');
            if(isset($_POST['canvas_futuro'])){
                foreach ($_POST['canvas_futuro'] as $id_respuesta_canvas) {
                  // echo "<pre>";
                  // print_r($_POST['id_canvas'][$posicion]);
                  // exit;
                    $canvas_futuro = RespuestasCanvasFuturo::find()->where('id = '.$id_respuesta_canvas.' AND id_planeacion = '.$planeacion->id.' AND eliminado = 0 AND seleccionada = 1')->one();
                    $respuesta_canvas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_canvas_futuro = '.$id_respuesta_canvas)->one();
                    if($respuesta_canvas){
                        // $respuesta_canvas->id_area_canvas = $_POST['id_canvas'][$posicion];
                        $respuesta_canvas->id_area_canvas = $canvas_futuro->id_area;
                        $respuesta_canvas->id_perspectiva = $_POST['id_perspectiva'][$posicion];
                        $respuesta_canvas->eliminado = 0;
                        $respuesta_canvas->save(false);

                        //Reagregamos a la nueva tabla
                        //Dui
                        // *********** HABILITAR ESTE
                        RespuestasObjetivos::updateAll(['eliminado' => 0], 'id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_canvas->id.' AND eliminado = 1');
                        /*$respuesta_objetivo_canvas = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_canvas->id.' AND eliminado = 1')->one();
                        $respuesta_objetivo_canvas->eliminado = 0;
                        $respuesta_objetivo_canvas->save(false);*/
                    }else{

                        $respuesta_canvas = new RespuestasObjetivosCanvas();
                        $respuesta_canvas->id_planeacion = $planeacion->id;
                        $respuesta_canvas->id_respuesta_canvas_futuro = $id_respuesta_canvas;
                        $respuesta_canvas->id_area_canvas = $canvas_futuro->id_area;
                        $respuesta_canvas->id_perspectiva = $_POST['id_perspectiva'][$id_respuesta_canvas];
                        $respuesta_canvas->eliminado = 0;
                        $respuesta_canvas->save(false);

                        //Agregamos a la nueva tabla
                        //Dui
                        /*$respuesta_objetivo_canvas = new RespuestasObjetivos();
                        $respuesta_objetivo_canvas->id_planeacion = $planeacion->id;
                        $respuesta_objetivo_canvas->tipo_procedencia = 1;
                        $respuesta_objetivo_canvas->id_respuesta_procedencia = $respuesta_canvas->id;
                        $respuesta_objetivo_canvas->id_area_canvas = $_POST['id_canvas'][$id_respuesta_canvas];
                        $respuesta_objetivo_canvas->id_perspectiva = $_POST['id_perspectiva'][$id_respuesta_canvas];
                        $respuesta_objetivo_canvas->eliminado = 0;
                        $respuesta_objetivo_canvas->save(false);*/
                    }
                }
            }

            //Se debe eliminar los objetivos nacientes de fusiones de objetivos posteriores a eliminar
            $respuestas_revisar_temporal_canvas_completo = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 1')->all();
            foreach ($respuestas_revisar_temporal_canvas_completo as $respuesta_revisar_temporal_canvas_completo) {
                $respuestas_objetivos_eliminar = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$respuesta_revisar_temporal_canvas_completo->id)->all();
                foreach ($respuestas_objetivos_eliminar as $respuesta_objetivo_eliminar) {
                    if($respuesta_objetivo_eliminar){
                        $respuesta_objetivo_eliminar->seleccionado = 0;
                        $respuesta_objetivo_eliminar->eliminado = 1;
                        $respuesta_objetivo_eliminar->save(false);

                        if($respuesta_objetivo_eliminar->id_par != 0){
                            $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id.' AND eliminado = 0')->one();
                            if(!$respuesta_hija_temporal_objetivo){
                                $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_objetivo_eliminar->id_par.' AND eliminado = 0')->one();
                                if($respuesta_hija_temporal_objetivo){
                                    $respuesta_hija_temporal_objetivo->id_padre = 0;
                                    $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                    $respuesta_hija_temporal_objetivo->eliminado = 1;
                                    $respuesta_hija_temporal_objetivo->save(false);
                                }
                            }else{
                                $respuesta_hija_temporal_objetivo->id_padre = 0;
                                $respuesta_hija_temporal_objetivo->seleccionado = 0;
                                $respuesta_hija_temporal_objetivo->eliminado = 1;
                                $respuesta_hija_temporal_objetivo->save(false);
                            }
                        }

                        //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                        $respuesta_par_temporal = RespuestasObjetivos::findOne($respuesta_objetivo_eliminar->id_par);
                        if($respuesta_par_temporal){
                            $respuesta_par_temporal->id_par = 0;
                            $respuesta_par_temporal->save(false);
                        }
                        $respuesta_objetivo_eliminar->id_par = 0;
                        $respuesta_objetivo_eliminar->save(false);
                    }
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionObtenerSelectores(){

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->all();
        $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->all();

        $id_area_canvas = '0';
        $id_perspectiva = '0';
        $respuesta = RespuestasObjetivosCompetencias::find()->where('id_planeacion = '.$planeacion->id.' AND id_competencia = '.$_POST['id'].' AND eliminado = 0')->one();
        if($respuesta){
            $id_area_canvas = $respuesta->id_area_canvas;
            $id_perspectiva = $respuesta->id_perspectiva;
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'opciones_canvas' => $opciones_canvas,
            'opciones_perspectivas' => $opciones_perspectivas,
            'id_area_canvas' => $id_area_canvas,
            'id_perspectiva' => $id_perspectiva,
        ];
    }

    public function actionObtenerSelectoresCanvas(){

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->all();
        $opciones_perspectivas = PerspectivasAnalisis::find()->where('eliminado = 0')->all();

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'opciones_canvas' => $opciones_canvas,
            'opciones_perspectivas' => $opciones_perspectivas,
        ];
    }

    public function actionObtenerRespuestasFoda(){

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $respuesta = RespuestasObjetivosFoda::findOne($_POST['id']);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'nombre' => $respuesta->nombre,
            'canvas' => $respuesta->obtenerCanvas(),
            'bsc' => $respuesta->obtenerBSC(),
            'accion' => $respuesta->accion,
        ];
    }

    public function actionAgregarObjetivo(){

        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $opciones_canvas = AreasCanvas::find()->where('eliminado = 0')->all();
        $opcion_bsc = PerspectivasAnalisis::findOne($_POST['id_perspectiva']);

        $nuevo_objetivo = new RespuestasObjetivos();
        $nuevo_objetivo->id_planeacion = $planeacion->id;
        $nuevo_objetivo->tipo_procedencia = 0;
        $nuevo_objetivo->id_respuesta_procedencia = 0;
        $nuevo_objetivo->objetivo = '';
        $nuevo_objetivo->id_area_canvas = 0;
        $nuevo_objetivo->id_perspectiva = $_POST['id_perspectiva'];
        $nuevo_objetivo->id_par = 0;
        $nuevo_objetivo->id_padre = 0;
        $nuevo_objetivo->id_usuario = \Yii::$app->user->getIdentity()->id;
        $nuevo_objetivo->eliminado = 0;
        $nuevo_objetivo->save(false);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'opciones_canvas' => $opciones_canvas,
            'bsc' => $opcion_bsc->nombre,
            'id' => $nuevo_objetivo->id,
        ];
    }

    public function actionModificarObjetivos()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){

            /*echo "<pre>";
            print_r($_POST);
            exit();*/
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $id_usuario = \Yii::$app->user->getIdentity()->id;

            $regresar = $_POST['regresar'];

            //Eliminamos los objetivos nuevos
            RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND id_usuario = '.$id_usuario.' AND eliminado = 0');
            if(isset($_POST['objetivo_nuevo'])){

                foreach ($_POST['objetivo_nuevo'] as $key_objetivo => $objetivo) {
                  $respuesta = RespuestasObjetivos::find()->where('id = '.$_POST['ids_nuevo'][$key_objetivo].' and id_usuario = '.$id_usuario)->one();

                  if (!$respuesta) {
                    $respuesta = new RespuestasObjetivos();
                  }

                    $respuesta->id_planeacion = $planeacion->id;
                    $respuesta->objetivo = $objetivo;
                    $respuesta->id_respuesta_procedencia = 0;
                    $respuesta->tipo_procedencia = 0;
                    $respuesta->id_area_canvas = $_POST['id_area_canvas_nuevo'][$key_objetivo];
                    $respuesta->id_usuario = $id_usuario;
                    $respuesta->eliminado = 0;
                    $respuesta->save(false);

                }
            }

            //Eliminamos los objetivos trabajados
            RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia != 0 AND id_usuario = '.$id_usuario.' AND eliminado = 0');

            if(isset($_POST['objetivo_trabajado_foda'])){
                foreach ($_POST['objetivo_trabajado_foda'] as $id_respuesta_procedencia => $objetivo) {
                    $respuesta = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 3 AND id_respuesta_procedencia = '.$id_respuesta_procedencia.' and id_usuario = '.$id_usuario)->one();

                    if (!$respuesta){
                        $respuesta = new RespuestasObjetivos();
                    }

                    $respuesta->id_planeacion = $planeacion->id;
                    $respuesta->objetivo = $objetivo;
                    $respuesta->tipo_procedencia = 3;
                    $respuesta->id_respuesta_procedencia = $id_respuesta_procedencia;
                    $respuesta->id_area_canvas = $_POST['id_area_canvas_trabajado_foda'][$id_respuesta_procedencia];
                    $respuesta->id_perspectiva = $_POST['id_perspectiva_trabajado_foda'][$id_respuesta_procedencia];
                    $respuesta->id_usuario = $id_usuario;
                    $respuesta->eliminado = $objetivo != '' ? 0 : 1;
                    $respuesta->save(false);
                    /*if($respuesta->save(false)){
                        $respuesta_procedencia = RespuestasObjetivosFoda::findOne($id_respuesta_procedencia);
                        $respuesta_procedencia->id_area_canvas = $respuesta->id_area_canvas;
                        $respuesta_procedencia->id_perspectiva = $respuesta->id_perspectiva;
                        $respuesta_procedencia->save(false);
                    }*/
                }
            }

            if(isset($_POST['objetivo_trabajado_competencia'])){
                foreach ($_POST['objetivo_trabajado_competencia'] as $id_respuesta_procedencia => $objetivo) {
                    $respuesta = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 2 AND id_respuesta_procedencia = '.$id_respuesta_procedencia.' and id_usuario = '.$id_usuario)->one();

                    if (!$respuesta){
                        $respuesta = new RespuestasObjetivos();
                    }

                    $respuesta->id_planeacion = $planeacion->id;
                    $respuesta->objetivo = $objetivo;
                    $respuesta->tipo_procedencia = 2;
                    $respuesta->id_respuesta_procedencia = $id_respuesta_procedencia;
                    $respuesta->id_area_canvas = $_POST['id_area_canvas_trabajado_competencia'][$id_respuesta_procedencia];
                    $respuesta->id_perspectiva = $_POST['id_perspectiva_trabajado_competencia'][$id_respuesta_procedencia];
                    $respuesta->id_usuario = $id_usuario;
                    $respuesta->eliminado = $objetivo != '' ? 0 : 1;
                    $respuesta->save(false);
                    /*if($respuesta->save(false)){
                        $respuesta_procedencia = RespuestasObjetivosCompetencias::findOne($id_respuesta_procedencia);
                        $respuesta_procedencia->id_area_canvas = $respuesta->id_area_canvas;
                        $respuesta_procedencia->id_perspectiva = $respuesta->id_perspectiva;
                        $respuesta_procedencia->save(false);
                    }*/
                }
            }

            if(isset($_POST['objetivo_trabajado_canvas'])){
                foreach ($_POST['objetivo_trabajado_canvas'] as $id_respuesta_procedencia => $objetivo) {
                    $respuesta = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND tipo_procedencia = 1 AND id_respuesta_procedencia = '.$id_respuesta_procedencia.' and id_usuario = '.$id_usuario)->one();

                    if (!$respuesta){
                        $respuesta = new RespuestasObjetivos();
                    }

                    $respuesta->id_planeacion = $planeacion->id;
                    $respuesta->objetivo = $objetivo;
                    $respuesta->tipo_procedencia = 1;
                    $respuesta->id_respuesta_procedencia = $id_respuesta_procedencia;
                    $respuesta->id_area_canvas = $_POST['id_area_canvas_trabajado_canvas'][$id_respuesta_procedencia];
                    $respuesta->id_perspectiva = $_POST['id_perspectiva_trabajado_canvas'][$id_respuesta_procedencia];
                    $respuesta->id_usuario = $id_usuario;
                    $respuesta->eliminado = $objetivo != '' ? 0 : 1;
                    $respuesta->save(false);
                    /*if($respuesta->save(false)){
                        $respuesta_procedencia = RespuestasObjetivosCanvas::findOne($id_respuesta_procedencia);
                        $respuesta_procedencia->id_area_canvas = $respuesta->id_area_canvas;
                        $respuesta_procedencia->id_perspectiva = $respuesta->id_perspectiva;
                        $respuesta_procedencia->save(false);
                    }*/
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionSeleccionarObjetivos()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //Deseleccionar todos los objetivos padres
            RespuestasObjetivos::updateAll(['seleccionado' => 0], 'id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND eliminado = 0');
            RespuestasObjetivos::updateAll(['seleccionado' => 0], 'id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia != 0 AND id_padre = 0 AND eliminado = 0');

            if(isset($_POST['objetivos_seleccionar'])){
                foreach ($_POST['objetivos_seleccionar'] as $key_objetivo => $id_objetivo) {
                    $respuesta = RespuestasObjetivos::findOne($id_objetivo);

                    //Regresamos a la vida el objetivo que si fue seleccionado
                    if($respuesta){
                        $respuesta->seleccionado = 1;
                        $respuesta->save(false);
                    }
                }
            }

            //Retirar el id_par y el id_padre de las fusiones de los eliminados
            $respuestas_revisar_objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = 0 AND seleccionado = 0')->all();
            $respuestas_revisar_objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia != 0 AND id_padre = 0 AND seleccionado = 0')->all();

            foreach ($respuestas_revisar_objetivos as $respuesta_revisar_objetivo) {

                //Aqui se retira el id_padre de los nacientes de fusiones
                if($respuesta_revisar_objetivo->id_par != 0){
                    $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_revisar_objetivo->id.' AND eliminado = 0')->one();
                    if(!$respuesta_hija_temporal_objetivo){
                        $respuesta_hija_temporal_objetivo = RespuestasObjetivos::find()->where('id_padre = '.$respuesta_revisar_objetivo->id_par.' AND eliminado = 0')->one();
                        if($respuesta_hija_temporal_objetivo){
                            $respuesta_hija_temporal_objetivo->id_padre = 0;
                            $respuesta_hija_temporal_objetivo->seleccionado = 0;
                            $respuesta_hija_temporal_objetivo->eliminado = 1;
                            $respuesta_hija_temporal_objetivo->save(false);
                        }
                    }else{
                        $respuesta_hija_temporal_objetivo->id_padre = 0;
                        $respuesta_hija_temporal_objetivo->seleccionado = 0;
                        $respuesta_hija_temporal_objetivo->eliminado = 1;
                        $respuesta_hija_temporal_objetivo->save(false);
                    }
                }

                //Aqui se retira el id_par de los eliminados y de los hermanos no eliminados
                $respuesta_par_temporal_objetivo = RespuestasObjetivos::findOne($respuesta_revisar_objetivo->id_par);
                if($respuesta_par_temporal_objetivo){
                    $respuesta_par_temporal_objetivo->id_par = 0;
                    $respuesta_par_temporal_objetivo->save(false);
                }
                $respuesta_revisar_objetivo->id_par = 0;
                $respuesta_revisar_objetivo->save(false);
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionAgruparFormulados()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            //A todas las respuestas padres les quitamos el id_par
            RespuestasObjetivos::updateAll(['id_par' => 0], 'id_planeacion = '.$planeacion->id.' AND id_padre = 0 AND seleccionado = 1 AND eliminado = 0');

            //Eliminamos todas las respuestas nacientes de fusiones
            RespuestasObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND id_padre != 0 AND eliminado = 0');

            if(isset($_POST['involucrados'])){
                foreach ($_POST['involucrados'] as $key_union => $ids_involucrados) {
                    $ids_involucrados_sep = explode('_', $ids_involucrados);

                    //Agregamos el id_par a la hermana 1
                    $respuesta_editar_objetivo_1 = RespuestasObjetivos::findOne($ids_involucrados_sep[0]);
                    $respuesta_editar_objetivo_1->id_par = $ids_involucrados_sep[1];
                    $respuesta_editar_objetivo_1->save(false);

                    //Agregamos el id_par a la hermana 2
                    $respuesta_editar_objetivo_2 = RespuestasObjetivos::findOne($ids_involucrados_sep[1]);
                    $respuesta_editar_objetivo_2->id_par = $ids_involucrados_sep[0];
                    $respuesta_editar_objetivo_2->save(false);

                    $respuesta_objetivo = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = '.$ids_involucrados_sep[0])->one();
                    if(!$respuesta_objetivo){
                        $respuesta_objetivo = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND id_respuesta_procedencia = 0 AND id_padre = '.$ids_involucrados_sep[1])->one();
                        if(!$respuesta_objetivo){
                            $respuesta_objetivo = new RespuestasObjetivos();
                        }
                    }

                    $respuesta_objetivo->id_planeacion = $planeacion->id;
                    $respuesta_objetivo->tipo_procedencia = 0;
                    $respuesta_objetivo->id_respuesta_procedencia = 0;
                    $respuesta_objetivo->objetivo = $_POST['objetivo'][$key_union];
                    $respuesta_objetivo->id_area_canvas = $_POST['id_area_canvas'][$key_union];
                    $respuesta_objetivo->id_perspectiva = $_POST['id_perspectiva'][$key_union];
                    $respuesta_objetivo->id_par = 0;
                    $respuesta_objetivo->id_padre = $ids_involucrados_sep[0];
                    $respuesta_objetivo->seleccionado = 1;
                    $respuesta_objetivo->eliminado = 0;
                    $respuesta_objetivo->save(false);
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionDefinirObjetivos()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            if(isset($_POST['definicion'])){
                foreach ($_POST['definicion'] as $id_objetivo => $definicion) {
                    $objetivo = RespuestasObjetivos::findOne($id_objetivo);
                    $objetivo->definicion = $definicion;
                    $objetivo->save(false);
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionMapa()
    {
        $regresar = '0';
        if(isset($_POST['guardar'])){
            $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

            $regresar = $_POST['regresar'];

            if(isset($_POST['objetivos'])){
                foreach ($_POST['objetivos'] as $id_perspectiva => $objetivos) {
                    foreach ($objetivos as $orden_objetivo => $id_objetivo) {
                        $objetivo = RespuestasObjetivos::findOne($id_objetivo);
                        if($objetivo){
                            $objetivo->orden = $orden_objetivo + 1;
                            $objetivo->save(false);
                        }
                    }
                }
            }

            RelacionesObjetivos::updateAll(['eliminado' => 1], 'id_planeacion = '.$planeacion->id.' AND eliminado = 0');

            if(isset($_POST['relaciones'])){
                foreach ($_POST['relaciones'] as $tipo_relacion => $relaciones) {
                    foreach ($relaciones as $ids_relacion) {
                        $ids_relacion_sep = explode('-', $ids_relacion);
                        $relacion = RelacionesObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND ((id_origen = '.$ids_relacion_sep[0].' AND id_destino = '.$ids_relacion_sep[1].') OR (id_origen = '.$ids_relacion_sep[1].' AND id_destino = '.$ids_relacion_sep[0].'))')->one();
                        if(!$relacion){
                            $relacion = new RelacionesObjetivos();
                            $relacion->id_planeacion = $planeacion->id;
                            $relacion->id_origen = $ids_relacion_sep[0];
                            $relacion->id_destino = $ids_relacion_sep[1];
                        }

                        $relacion->tipo_relacion = $tipo_relacion;
                        $relacion->eliminado = 0;
                        $relacion->save(false);
                    }
                }
            }
        }
        return $this->redirect(['objetivos/desarrollo', 'regresar' => $regresar]);
    }

    public function actionReporte()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();

        $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();

        $objetivos_totales = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();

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
            'opciones_perspectivas_ordenadas' => $opciones_perspectivas_ordenadas,
            'objetivos_totales' => $objetivos_totales,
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

    public function actionSigSeccion(){
      if (isset($_POST['sig-seccion-objetivos'])) {
        $total = new Validaciones();
        $total->objetivos(1);
      }
    }
}
