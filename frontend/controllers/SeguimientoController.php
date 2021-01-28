<?php
namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

use yii\filters\AccessControl;
use yii\filters\VerbFilter;

use \DateTime;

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
use common\models\RespuestasObjetivosFoda;
use common\models\RespuestasObjetivosCompetencias;
use common\models\RespuestasObjetivosCanvas;
use common\models\RespuestasObjetivos;
use common\models\ObjetivosPermitidos;
use common\models\RelacionesObjetivos;
use common\models\UsuariosClientes;
use common\models\PlaneacionMeses;
use common\models\Planeaciones;
use common\models\ConfiguracionMeses;
use common\models\Iniciativas;
use common\models\ResultadosIniciativas;
use common\models\ObjetivosPlaneacionMeses;
use common\models\InstruccionesSeguimiento;
use common\components\Validaciones;
use db\Query;


class SeguimientoController extends Controller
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
                        'actions' => ['instrucciones', 'desarrollo', 'seleccionar-foda', 'agrupar-foda', 'seleccionar-competencias',
                        'seleccionar-canvas', 'obtener-selectores', 'obtener-selectores-canvas', 'obtener-respuestas-foda',
                        'agregar-objetivo', 'modificar-objetivos', 'seleccionar-objetivos', 'agrupar-formulados', 'definir-objetivos',
                        'mapa', 'asignacion', 'agregar-iniciativa', 'guardar-asignacion', 'obtener-reglas', 'guardar-reglas',
                        'borrar-iniciativa', 'calendario', 'seguimiento', 'guardar-seguimiento', 'guardar-calendario', 'agregar-resultado',
                        'borrar-resultado', 'resumen-seguimiento', 'obtener-iniciativas', 'resumen-objetivos', 'obtener-objetivos',
                        'guardar-archivo', 'guardar-observ', 'get-all-f', 'eliminar-archivo', 'abrir-img', 'ins-cal', 'resumen-resultados',
                        'obtener-resultados', 'enviar-objetivos', 'enviar-iniciativas', 'enviar-resultados', 'hash-name', 'reporte'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
		'except' => ['enviar-objetivos', 'enviar-iniciativas', 'enviar-resultados']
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

        $seccion = SeccionesHiker::findOne('12');

        return $this->render('instrucciones', [
            'seccion' => $seccion,
        ]);
    }

    public function actionAsignacion()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();

        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
        $params = array();

        foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
            $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
        }

        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC]);
        $objetivosDataProvider = new ActiveDataProvider([
            'query' => $objetivos,
            'pagination' => false,
        ]);

        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

        return $this->render('asignacion', [
            'planeacion' => $planeacion,
            'planeacion_meses' => $planeacion_meses,
            'objetivosDataProvider' => $objetivosDataProvider,
            'usuarios' => $usuarios,
        ]);
    }

    public function actionAgregarIniciativa()
    {
        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['id_tipo_cliente' => SORT_ASC, 'apellido' => SORT_ASC, 'nombre' => SORT_ASC])->all();

        $iniciativa = new Iniciativas();
        $iniciativa->id_respuesta_objetivo = $_POST['id_objetivo'];
        $iniciativa->fecha_inicio = date('Y-m-d');
        $iniciativa->fecha_fin = date('Y-m-d');
        $iniciativa->save(false);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'iniciativa' => $iniciativa,
            'usuarios' => $usuarios,
        ];
    }

    public function actionGuardarAsignacion()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if(isset($_POST['guardar'])){
            $planeacion->visibilidad_objetivos = $_POST['visibilidad_objetivos'];
            $planeacion->save(false);

            if(isset($_POST['id_objetivo'])){
                foreach ($_POST['id_objetivo'] as $posicion => $id_objetivo) {
                    $objetivo = RespuestasObjetivos::findOne($id_objetivo);
                    if($objetivo){
                        $objetivo->tipo_indicador = $_POST['tipo_indicador'][$posicion];
                        $objetivo->indicador = $_POST['indicador'][$posicion];
                        $objetivo->comentarios_indicador = $_POST['comentarios_indicador'][$posicion];
                        $objetivo->meta_global = $_POST['meta_global'][$posicion];
                        $objetivo->duracion = $_POST['duracion'][$posicion];
                        $objetivo->id_responsable = $_POST['responsable'][$posicion];
                        $objetivo->save(false);
                    }
                }
            }

            if(isset($_POST['id_iniciativa'])){
                foreach ($_POST['id_iniciativa'] as $id_objetivo => $iniciativas) {
                    foreach ($iniciativas as $key_iniciativa => $id_iniciativa) {
                        $iniciativa = Iniciativas::findOne($id_iniciativa);
                        if($iniciativa){
                            $iniciativa->nombre = $_POST['iniciativa'][$id_objetivo][$key_iniciativa];
                            $iniciativa->id_responsable = $_POST['id_responsable'][$id_objetivo][$key_iniciativa];

                            if(strlen($_POST['fecha_inicio'][$id_objetivo][$key_iniciativa]) > 10){
                                $fecha_inicio_total_sep = explode(' ', $_POST['fecha_inicio'][$id_objetivo][$key_iniciativa]);
                                $fecha_inicio_total = $fecha_inicio_total_sep[0];
                                $fecha_inicio_sep = explode('/', $fecha_inicio_total);
                                $iniciativa->fecha_inicio = $fecha_inicio_sep[2].'-'.str_pad($fecha_inicio_sep[1], 2, '0', STR_PAD_LEFT).'-'.str_pad($fecha_inicio_sep[0], 2, '0', STR_PAD_LEFT);
                            }else{
                                $iniciativa->fecha_inicio = $_POST['fecha_inicio'][$id_objetivo][$key_iniciativa];
                            }

                            if(strlen($_POST['fecha_fin'][$id_objetivo][$key_iniciativa]) > 10){
                                $fecha_fin_total_sep = explode(' ', $_POST['fecha_fin'][$id_objetivo][$key_iniciativa]);
                                $fecha_fin_total = $fecha_fin_total_sep[2];
                                $fecha_fin_sep = explode('/', $fecha_fin_total);
                                $iniciativa->fecha_fin = $fecha_fin_sep[2].'-'.str_pad($fecha_fin_sep[1], 2, '0', STR_PAD_LEFT).'-'.str_pad($fecha_fin_sep[0], 2, '0', STR_PAD_LEFT);
                            }else{
                                $iniciativa->fecha_fin = $_POST['fecha_fin'][$id_objetivo][$key_iniciativa];
                            }

                            $iniciativa->save(false);
                        }
                    }
                }
            }
        }

        return $this->redirect('asignacion');
    }

    public function actionObtenerReglas()
    {
        $inicio_g = '0';
        $fin_g = '0';
        $inicio_r = '0';
        $fin_r = '0';
        $inicio_e = '0';
        $fin_e = '0';
        $no_aplica = '0';
        $origen = '0';

        $planeacion_mes = PlaneacionMeses::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND ano = '.$_POST['ano'].' AND mes = '.$_POST['mes'].' AND eliminado = 0')->one();
        if($planeacion_mes){

            $configuracion_mes = ConfiguracionMeses::find()->where('id_planeacion_mes = '.$planeacion_mes->id.' AND id_respuesta_objetivo = '.$_POST['id_objetivo'].' AND eliminado = 0')->one();
            if($configuracion_mes){
                $inicio_g = $configuracion_mes->inicio_g;
                $fin_g = $configuracion_mes->fin_g;
                $inicio_r = $configuracion_mes->inicio_r;
                $fin_r = $configuracion_mes->fin_r;
                $inicio_e = $configuracion_mes->inicio_e;
                $fin_e = $configuracion_mes->fin_e;
                $no_aplica = $configuracion_mes->no_aplica;
            }
        }else{
            if($_POST['ano'] == '0' && $_POST['mes'] == '0'){
                $configuracion_mes = ConfiguracionMeses::find()->where('id_planeacion_mes = 0 AND id_respuesta_objetivo = '.$_POST['id_objetivo'].' AND eliminado = 0')->one();
                if($configuracion_mes){
                    $inicio_g = $configuracion_mes->inicio_g;
                    $fin_g = $configuracion_mes->fin_g;
                    $inicio_r = $configuracion_mes->inicio_r;
                    $fin_r = $configuracion_mes->fin_r;
                    $inicio_e = $configuracion_mes->inicio_e;
                    $fin_e = $configuracion_mes->fin_e;
                    $no_aplica = $configuracion_mes->no_aplica;
                    $origen = $configuracion_mes->origen;
                }
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'inicio_g' => $inicio_g,
            'fin_g' => $fin_g,
            'inicio_r' => $inicio_r,
            'fin_r' => $fin_r,
            'inicio_e' => $inicio_e,
            'fin_e' => $fin_e,
            'no_aplica' => $no_aplica,
            'origen' => $origen,
        ];
    }

    public function actionGuardarReglas()
    {
        $guardado = '0';
        $planeacion_mes = PlaneacionMeses::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND ano = '.$_POST['ano'].' AND mes = '.$_POST['mes'].' AND eliminado = 0')->one();
        if($planeacion_mes){
            $configuracion_mes = ConfiguracionMeses::find()->where('id_planeacion_mes = '.$planeacion_mes->id.' AND id_respuesta_objetivo = '.$_POST['id_objetivo'].' AND eliminado = 0')->one();
            if(!$configuracion_mes){
                $configuracion_mes = new ConfiguracionMeses();
                $configuracion_mes->id_planeacion_mes = $planeacion_mes->id;
                $configuracion_mes->id_respuesta_objetivo = $_POST['id_objetivo'];
            }

            $configuracion_mes->inicio_g = $_POST['inicio_g'];
            $configuracion_mes->fin_g = $_POST['fin_g'];
            $configuracion_mes->inicio_r = $_POST['inicio_r'];
            $configuracion_mes->fin_r = $_POST['fin_r'];
            $configuracion_mes->inicio_e = $_POST['inicio_e'];
            $configuracion_mes->fin_e = $_POST['fin_e'];
            $configuracion_mes->no_aplica = $_POST['no_aplica'];
            $configuracion_mes->origen = $_POST['origen'];
            $configuracion_mes->eliminado = 0;

            if($configuracion_mes->save(false)){
                $guardado = '1';
            }
        }

        if($_POST['ano'] == '0' && $_POST['mes'] == '0'){
            $configuracion_mes = ConfiguracionMeses::find()->where('id_planeacion_mes = 0 AND id_respuesta_objetivo = '.$_POST['id_objetivo'].' AND eliminado = 0')->one();
            if(!$configuracion_mes){
                $configuracion_mes = new ConfiguracionMeses();
                $configuracion_mes->id_planeacion_mes = '0';
                $configuracion_mes->id_respuesta_objetivo = $_POST['id_objetivo'];
            }

            $configuracion_mes->inicio_g = $_POST['inicio_g'];
            $configuracion_mes->fin_g = $_POST['fin_g'];
            $configuracion_mes->inicio_r = $_POST['inicio_r'];
            $configuracion_mes->fin_r = $_POST['fin_r'];
            $configuracion_mes->inicio_e = $_POST['inicio_e'];
            $configuracion_mes->fin_e = $_POST['fin_e'];
            $configuracion_mes->no_aplica = $_POST['no_aplica'];
            $configuracion_mes->origen = $_POST['origen'];
            $configuracion_mes->eliminado = 0;

            if($configuracion_mes->save(false)){
                $guardado = '1';
            }
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'guardado' => $guardado,
        ];
    }

    public function actionBorrarIniciativa()
    {
        $borrada = '0';
        $iniciativa = Iniciativas::findOne($_POST['id_iniciativa']);
        if($iniciativa){
            $iniciativa->eliminado = '1';
            if($iniciativa->save(false))
                $borrada = '1';
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'borrada' => $borrada,
        ];
    }

    public function actionCalendario()
    {
        $total = new Validaciones();

        if ($total->objetivos(2) == true) {
          $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
          $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();

          $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
          $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
          $params = array();

          foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
              $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
          }

          /*Tanto para lider como colaborador, se obtendrán todas las respuestas_objetivos
          que pertenezcan a su planeación, después mediante el Modelo en la función
          obtenerIniciativas() se filtrarán para el colaborador los objetivos de los
          que es responsable y de los que no es responsable pero en alguna de sus
          iniciativas si es responsable. */
          $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC]);

          $objetivosDataProvider = new ActiveDataProvider([
              'query' => $objetivos,
              'pagination' => false,
          ]);

          $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['id_tipo_cliente' => SORT_ASC, 'apellido' => SORT_ASC, 'nombre' => SORT_ASC])->all();


          return $this->render('calendario', [
              'planeacion' => $planeacion,
              'planeacion_meses' => $planeacion_meses,
              'objetivosDataProvider' => $objetivosDataProvider,
              'usuarios' => $usuarios,
              'objetivos' => $objetivos,
          ]);
        } else {
          return $this->redirect(['/objetivos/instrucciones']);
        }
    }

    public function actionGuardarCalendario(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if(isset($_POST['guardar'])){

            if(isset($_POST['valor'])){
                foreach ($_POST['valor'] as $id_objetivo => $valores_meses) {
                    foreach ($valores_meses as $id_planeacion_mes => $valor) {
                        $objetivo_valor = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$id_objetivo.' AND id_planeacion_mes = '.$id_planeacion_mes.' AND eliminado = 0')->one();
                        if(!$objetivo_valor){
                            $objetivo_valor = new ObjetivosPlaneacionMeses();
                            $objetivo_valor->id_respuesta_objetivo = $id_objetivo;
                            $objetivo_valor->id_planeacion_mes = $id_planeacion_mes;
                            $objetivo_valor->eliminado = '0';
                        }

                        $objetivo_valor->valor = $valor != '' ? $valor : '';
                        $objetivo_valor->save(false);
                    }
                }
            }

            $objetivos_total_calcular = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
            foreach ($objetivos_total_calcular as $objetivo) {
                $configuracion_total = ConfiguracionMeses::find()->where('id_planeacion_mes = 0 AND id_respuesta_objetivo = '.$objetivo->id.' AND eliminado = 0')->one();

                if($configuracion_total->origen != '0'){
                    $objetivo_total = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$objetivo->id.' AND id_planeacion_mes = 0 AND eliminado = 0')->one();
                    if(!$objetivo_total){
                        $objetivo_total = new ObjetivosPlaneacionMeses();
                        $objetivo_total->id_respuesta_objetivo = $objetivo->id;
                        $objetivo_total->id_planeacion_mes = '0';
                        $objetivo_total->eliminado = '0';
                    }

                    if($configuracion_total->origen == '1'){
                        $valor_resultante = 0;
                        $objetivos_valores = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$objetivo->id.' AND id_planeacion_mes != 0 AND eliminado = 0')->all();
                        foreach ($objetivos_valores as $objetivo_valor) {
                            if(is_numeric($objetivo_valor->valor))
                                $valor_resultante += $objetivo_valor->valor;
                        }
                        $objetivo_total->valor = $valor_resultante;
                    }

                    if($configuracion_total->origen == '2'){
                        $valor_resultante = 0;
                        $respuesta_objetivo_total = RespuestasObjetivos::findOne($objetivo->id);
                        $total_no_aplica = ConfiguracionMeses::find()->where('id_planeacion_mes != 0 AND id_respuesta_objetivo = '.$objetivo->id.' AND no_aplica = 1 AND eliminado = 0')->count();
                        $contador_resultante = $respuesta_objetivo_total->duracion - $total_no_aplica;
                        $objetivos_valores = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$objetivo->id.' AND id_planeacion_mes != 0 AND eliminado = 0')->all();
                        if(count($objetivos_valores)){
                            foreach ($objetivos_valores as $objetivo_valor) {
                                if(is_numeric($objetivo_valor->valor))
                                    $valor_resultante += $objetivo_valor->valor;
                            }
                        }

                        if($contador_resultante == 0){
                            $contador_resultante = 1;
                        }

                        if($objetivo->tipo_indicador == '3')
                            $objetivo_total->valor = round($valor_resultante / $contador_resultante);
                        else
                            $objetivo_total->valor = $valor_resultante / $contador_resultante;
                    }

                    $objetivo_total->save(false);
                }
            }

            if(isset($_POST['total'])){
                foreach ($_POST['total'] as $id_objetivo => $valor) {
                    $objetivo_total = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$id_objetivo.' AND id_planeacion_mes = 0 AND eliminado = 0')->one();
                    if(!$objetivo_total){
                        $objetivo_total = new ObjetivosPlaneacionMeses();
                        $objetivo_total->id_respuesta_objetivo = $id_objetivo;
                        $objetivo_total->id_planeacion_mes = '0';
                        $objetivo_total->eliminado = '0';
                    }

                    $objetivo_total->valor = $valor != '' ? $valor : '';
                    $objetivo_total->save(false);
                }
            }
        }

        return $this->redirect('calendario');
    }

    public function actionSeguimiento()
    {
      $total = new Validaciones();

      if ($total->objetivos(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
        $usuario = \Yii::$app->user->getIdentity();
        $params = array();

        foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
            $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
        }

        $ids_iniciativa = array();
        $ids_iniciativa[] = '0';
        $resultados_asignados = ResultadosIniciativas::find()->select(['resultados_iniciativas.id_iniciativa'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.id_responsable = '.\Yii::$app->user->getIdentity()->id.' AND respuestas_objetivos.eliminado = 0 AND iniciativas.eliminado = 0 AND resultados_iniciativas.eliminado = 0')->all();
        foreach ($resultados_asignados as $resultado_asignado) {
            $ids_iniciativa[] = $resultado_asignado->id_iniciativa;
        }

        if ($usuario->id_tipo_cliente == 1) {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('(respuestas_objetivos.id_planeacion = '.$planeacion->id.') AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 and respuestas_objetivos.seleccionado = 1')
          // orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC]);
            ->orderBy([new \yii\db\Expression('FIELD (respuestas_objetivos.id_perspectiva, '.implode(',', $params).')'), 'respuestas_objetivos.orden' => SORT_ASC, 'iniciativas.id' => SORT_ASC]);

        } else {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('(iniciativas.id_responsable = '.\Yii::$app->user->getIdentity()->id.' OR respuestas_objetivos.id_responsable = '.\Yii::$app->user->getIdentity()->id.' OR iniciativas.id IN ('.implode(',', $ids_iniciativa).')) AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 and respuestas_objetivos.seleccionado = 1')
            ->orderBy([new \yii\db\Expression('FIELD (respuestas_objetivos.id_perspectiva, '.implode(',', $params) . ')'), 'respuestas_objetivos.orden' => SORT_ASC, 'iniciativas.id' => SORT_ASC]);
        }

        $iniciativasDataProvider = new ActiveDataProvider([
            'query' => $iniciativas,
            'pagination' => false,
        ]);


        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

        return $this->render('seguimiento', [
            'iniciativasDataProvider' => $iniciativasDataProvider,
            'usuarios' => $usuarios,
        ]);
      } else {
        return $this->redirect(['/objetivos/instrucciones']);
      }
    }

    public function actionGuardarSeguimiento()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $id_usuario = \Yii::$app->user->getIdentity()->id;

        foreach ($_POST['id_responsable_resultado'] as $key => $value) {

          $seguimientos = ResultadosIniciativas::find()->where('id = '.$key.' and resultado = 1 and eliminado = 0')->all();

          if (count($seguimientos) > 0) {
            foreach ($seguimientos as $key => $value) {
              $value->resultado = '0';
              $value->save();
            }
          }

          if(isset($_POST['nombre_resultado'])){
              foreach ($_POST['nombre_resultado'] as $id_resultado => $nombre) {
                  $resultado = ResultadosIniciativas::findOne($id_resultado);
                  if($resultado){
                      $resultado->id_responsable = $_POST['id_responsable_resultado'][$id_resultado];
                      $resultado->nombre = $_POST['nombre_resultado'][$id_resultado];

                      $iniciativa = Iniciativas::findOne($resultado->id_iniciativa);
                      if($iniciativa){
                          $fecha_tiempo = strtotime($iniciativa->fecha_inicio.' 00:00:00') + ((60 * 60 * 24 * 7) * ($_POST['semana_resultado'][$id_resultado] - 1));
                          if($_POST['semana_resultado'][$id_resultado] != '0'){
                              $resultado->fecha = gmdate('Y-m-d', $fecha_tiempo);
                          }
                          $resultado->save(false);
                      }
                  }
              }
          }

          if(isset($_POST['resultado_chequeo'])){

              foreach ($_POST['resultado_chequeo'] as $id_resultado => $chequeo) {
                  $resultado = ResultadosIniciativas::findOne($id_resultado);
                  if($resultado){
                      $resultado->resultado = '1';
                      $resultado->save(false);
                  }
              }
          }

        }

        return $this->redirect(['seguimiento/seguimiento']);
    }

    public function actionGuardarArchivo(){
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $respuesta = array();
        $modelResultado = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'].' and eliminado = 0')->one();

        if(isset($_POST['id_usuario'])){

         // Count total files
         $countfiles = count($_FILES['file']['name']);

         if ($_FILES['file']['error'] > 0){

             $respuesta['respuesta']=false;
         }else{

             $modelResultado->createDir();

             if(file_exists($modelResultado->getUrl($_POST['filename']))){

                 $modelResultado->deleteFile();
             }

             // echo "<pre>";
             // print_r($countfiles);
             if ($countfiles > 0) {
               // Looping all files
               for($i=0;$i<$countfiles;$i++){
                 $sourcePath = $_FILES['file']['tmp_name'];
                 // echo "<pre>";
                 // print_r($sourcePath);

                 $targetPath = $modelResultado->getPath($_POST['filename']);
                 // echo "<pre>";
                 // print_r($targetPath);

                 if(move_uploaded_file($sourcePath,$targetPath)){
                     $respuesta['respuesta'] = true;
                 }else{
                     $respuesta['respuesta'] = false;
                 }
               }
             } else {
               $respuesta['respuesta'] = false;
             }
         }

         return ['respuestas' => $respuesta];
       } else {
         $respuesta['respuesta'] = false;
         return ['respuestas' => $respuesta];
       }
    }

    public function actionGuardarObserv(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
      $respuesta = array();

      if (isset($_POST['observacion']) && trim($_POST['observacion']) != "") {
        if (isset($_POST['id_resultado'])) {
            $modelResultado = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'].' and eliminado = 0')->one();
            $modelResultado->observacion = $_POST['observacion'];
            $modelResultado->save();

            $respuesta['respuesta'] = 'Observación guardada con éxito';
        } else {
          $respuesta['respuesta'] = 'Error al guardar la observacion';
        }
      } else {
        $respuesta['respuesta'] = '';
      }

      return ['respuestas' => $respuesta];
    }

    public function actionAgregarResultado()
    {
        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['id_tipo_cliente' => SORT_ASC, 'apellido' => SORT_ASC, 'nombre' => SORT_ASC])->all();

        $resultado = new ResultadosIniciativas();
        $resultado->id_iniciativa = $_POST['id_iniciativa'];
        $resultado->fecha = '0000-00-00';
        $resultado->save(false);

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'resultado' => $resultado,
            'usuarios' => $usuarios,
        ];
    }

    public function actionBorrarResultado()
    {
        $borrado = '0';
        $resultado = ResultadosIniciativas::findOne($_POST['id_resultado']);
        if($resultado){
            $resultado->eliminado = '1';
            if($resultado->save(false))
                $borrado = '1';
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'borrado' => $borrado,
        ];
    }

    public function actionResumenSeguimiento()
    {
      $total = new Validaciones();

      if ($total->objetivos(2) == true) {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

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

        return $this->render('resumen_seguimiento', [
            'usuarios' => $usuarios,
            'total_iniciativas' => $total_iniciativas,
            'cumplimiento_global' => number_format(round($division, 2), 2, '.', ''),
            'tiempo_transcurrido' => $tiempo_transcurrido,
        ]);
      } else {
        return $this->redirect(['/objetivos/instrucciones']);
      }
    }

    public function actionResumenResultados()
    {
      $total = new Validaciones();

      if ($total->objetivos(2) == true) {
        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

        return $this->render('resumen_resultados', [
            'usuarios' => $usuarios,
        ]);
      } else {
        return $this->redirect(['/objetivos/instrucciones']);
      }
    }

    public function actionObtenerResultados()
    {
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

      if ($_POST['id_responsable'] == 0) {
        $total_resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*', 'iniciativas.nombre AS res_nom', 'iniciativas.id_respuesta_objetivo'])
        ->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND resultados_iniciativas.fecha >= '.$planeacion->fecha_inicio.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->asArray()->all();
      } else {
        $total_resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*', 'iniciativas.nombre AS res_nom', 'iniciativas.id_respuesta_objetivo'])
        ->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND resultados_iniciativas.id_responsable = '.$_POST['id_responsable'].' AND resultados_iniciativas.fecha >= '.$planeacion->fecha_inicio.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->asArray()->all();
      }

      $resultados2 = array();

      foreach ($total_resultados as $key => $res) {
        // Voy a llamar a la función obtenerIdObjetivo() de RespuestasObjetivos para generar el Id y añadirlo (append) a $total_resultados
        $resp_obj = RespuestasObjetivos::find()->where('id = '.$res['id_respuesta_objetivo'])->one();
        $resultados2[$key]['num_obj'] = $resp_obj->obtenerIdObjetivo();

        $resultados2[$key]['resultado'] = $res['nombre'];

        $usr = UsuariosClientes::find()->where('id = '.$res['id_responsable'])->one();
        $resultados2[$key]['responsable'] = $usr->nombre;

        $fecha = explode('-',$res['fecha']);
        $date = new DateTime($res['fecha']);
        $week = $date->format("W");

        $resultados2[$key]['semana'] = 'Semana '.$week.'-'.$fecha[0];
        $resultados2[$key]['estatus'] = $res['resultado'];
      }

      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      return [
          'resultados' => $resultados2,
      ];
    }

    public function actionObtenerIniciativas()
    {
        $general_cumplidos = 0;
        $general_resultados = 0;
        $general_porcentaje = 0;
        $iniciativas_array = array();
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        if ($_POST['id_responsable'] == 0){
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->all();
        } else {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('iniciativas.id_responsable = '.$_POST['id_responsable'].' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->all();
        }
        foreach ($iniciativas as $iniciativa) {
            $total_resultados = ResultadosIniciativas::find()->where('id_iniciativa = '.$iniciativa->id.' AND eliminado = 0')->count();
            $total_cumplidos = ResultadosIniciativas::find()->where('id_iniciativa = '.$iniciativa->id.' AND resultado = 1 AND eliminado = 0')->count();

            $general_cumplidos += $total_cumplidos;
            $general_resultados += $total_resultados;

            $iniciativas_array[] = array(
                'id_objetivo' => $iniciativa->obtenerObjetivo()->obtenerIdObjetivo(),
                'iniciativa' => $iniciativa->nombre,
                'resultados' => $total_cumplidos.'/'.$total_resultados,
                'porcentaje' => $iniciativa->obtenerPorcentaje(),
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'iniciativas' => $iniciativas_array,
            'general_cumplidos' => $general_cumplidos,
            'general_resultados' => $general_resultados,
            'general_porcentaje' => $general_resultados == 0 ? '0.00' : number_format(round((($general_cumplidos * 100) / $general_resultados), 2), 2, '.', ''),
        ];
    }

    public function actionResumenObjetivos()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $usuarios = UsuariosClientes::find()->where('id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND status = 10')->orderBY(['nombre' => SORT_ASC])->all();

        $total_objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->count();

        $total_meses_posibles = 0;
        $meses_grave = 0;
        $meses_normal = 0;
        $meses_excelente = 0;
        $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();
        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
        foreach ($objetivos as $objetivo) {
            $total_meses_posibles += $objetivo->duracion;
            foreach ($planeacion_meses as $planeacion_mes) {

                if(!$objetivo->obtenerAplica($planeacion_mes->id)){
                    $total_meses_posibles--;
                }else{
                    if($objetivo->obtenerStatusValor($planeacion_mes->id) != ''){
                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'grave'){
                            $meses_grave++;
                        }

                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'normal'){
                            $meses_normal++;
                        }

                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'bueno'){
                            $meses_excelente++;
                        }
                    }
                }

            }
        }

        return $this->render('resumen_objetivos', [
            'usuarios' => $usuarios,
            'total_meses_posibles' => $total_meses_posibles,
            'meses_grave' => $meses_grave,
            'meses_normal' => $meses_normal,
            'meses_excelente' => $meses_excelente,
        ]);
    }

    public function actionObtenerObjetivos()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $general_graves = 0;
        $general_normales = 0;
        $general_excelentes = 0;
        $general_totales = 0;
        $objetivos_array = array();
        $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();
        if ($_POST['id_responsable'] == 0){
          $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
        } else {
          $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND id_responsable = '.$_POST['id_responsable'].' AND eliminado = 0')->all();
        }

        foreach ($objetivos as $objetivo) {

            $total_meses_posibles = 0;
            $meses_grave = 0;
            $meses_normal = 0;
            $meses_excelente = 0;

            $responsable = UsuariosClientes::find()->where('id = '.$objetivo->id_responsable)->one();
            $total_meses_posibles += $objetivo->duracion;
            foreach ($planeacion_meses as $planeacion_mes) {
                if(!$objetivo->obtenerAplica($planeacion_mes->id)){
                    $total_meses_posibles--;
                }else{
                    if($objetivo->obtenerStatusValor($planeacion_mes->id) != ''){
                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'grave'){
                            $meses_grave++;
                            $general_graves++;
                        }

                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'normal'){
                            $meses_normal++;
                            $general_normales++;
                        }

                        if($objetivo->obtenerStatusValor($planeacion_mes->id) == 'bueno'){
                            $meses_excelente++;
                            $general_excelentes++;
                        }
                    }
                }
            }


            $general_totales += $total_meses_posibles;

            $objetivos_array[] = array(
                'objetivo' => $objetivo->objetivo,
                'indicador' => $objetivo->indicador,
                'responsable' => $responsable->nombre.' '.$responsable->apellido,
                'grave' => $meses_grave.' / '.$total_meses_posibles,
                'normal' => $meses_normal.' / '.$total_meses_posibles,
                'excelente' => $meses_excelente.' / '.$total_meses_posibles,
            );
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'objetivos' => $objetivos_array,
            'general_graves' => $general_graves.' / '.$general_totales,
            'general_normales' => $general_normales.' / '.$general_totales,
            'general_excelentes' => $general_excelentes.' / '.$general_totales,
        ];
    }


    public function actionGetAllF(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      if (isset($_POST['id_resultado'])) {
        $res_ini = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'].' and eliminado = 0')->one();

        if($res_ini->getExistingFiles())
          return json_encode($res_ini->getExistingFiles());
        else
          return false;
      }
    }

    public function actionEliminarArchivo(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      if (isset($_POST['archivo'])) {
        $res_ini = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'])->one();

        if ($res_ini->deleteFile($_POST['archivo']) == true)
          return true;
        else
          return false;
      }
    }

    public function actionAbrirImg(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      if(isset($_POST['id_resultado'])){
        $res_ini = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'])->one();
        $nombre_arch = $_POST['nombre_arch'];

        // **************DESDE AQUÍ
        $nombre = explode('.', $nombre_arch);
        // echo "<pre>";
        // print_r($nombre[0]);
        // exit;
        $extension = $nombre[1];
        $sourcePath = $res_ini->getPath($nombre_arch);
        $newSoursePath = explode('/', $sourcePath);
        $newSoursePath[11] = $nombre[0].'.'.$extension;
        $newSoursePath2 = join('/', $newSoursePath);
        rename($sourcePath, $newSoursePath2);
        // ************ HASTA AQUI
        $url = $res_ini->getUrl2(strval($nombre[0].'.'.$extension));
        // $url = $res_ini->getUrl(strval($_POST['nombre_arch']));


        if ($url != false)
          return $url;
        else
          return false;
      }
    }

    public function actionHashName(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      if(isset($_POST['id_resultado'])){
        $res_ini = ResultadosIniciativas::find()->where('id = '.$_POST['id_resultado'])->one();
        $nombre_arch = $_POST['nombre_arch'];

        // **************DESDE AQUÍ
        $nombre = explode('.', $nombre_arch);
        $h_name = $res_ini->getHash($nombre[0]);
        // echo "<pre>";
        // print_r($nombre[0]);
        // exit;
        $extension = $nombre[1];
        $sourcePath = $res_ini->getPath2($nombre_arch);
        $newSoursePath = explode('/', $sourcePath);
        $newSoursePath[11] = $h_name.'.'.$extension;
        $newSoursePath2 = join('/', $newSoursePath);

        if (rename($sourcePath, $newSoursePath2))
          return true;
        else
          return false;
      }
    }

    public function actionInsCal(){
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

      $instr =InstruccionesSeguimiento::find()->where('id = 1')->one();

      return $instr;
    }

    public function actionEnviarObjetivos(){

        $meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
        $fecha = date('Y-m-d');
        $fecha_sep = explode('-', $fecha);

        //Filtrar planeaciones entre fecha inicio y feca fin
        //Filtrar por responsables por distinct en objetivos
        //Foreach a los objetivos
        //Se busca la configuracion_mes por el id_plnaeacion_mes en base a planeacion_meses y el id_respuesta_objetivo
        //Se mete al array si es que aplica

        $planeaciones = Planeaciones::find()->where('fecha_inicio <= "'.date('Y-m-d').'" AND fecha_fin >= "'.date('Y-m-d').'" AND eliminado = 0')->all();
        foreach ($planeaciones as $planeacion) {
            $responsables = RespuestasObjetivos::find()->select('id_responsable')->distinct()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
            foreach ($responsables as $responsable) {
                $usuario = UsuariosClientes::findOne($responsable->id_responsable);
                $id_responsable = $usuario->id;
                $objetivos_array = array();
                $objetivos = RespuestasObjetivos::find()->select(['id', 'objetivo'])->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND id_responsable = '.$id_responsable.' AND eliminado = 0')->all();
                $planeacion_mes = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND ano = '.$fecha_sep[0].' AND mes = '.ltrim($fecha_sep[1], '0').' AND eliminado = 0')->one();
                if($planeacion_mes){
                    foreach ($objetivos as $objetivo) {
                        $configuracion_mes = ConfiguracionMeses::find()->where('id_planeacion_mes = '.$planeacion_mes->id.' AND id_respuesta_objetivo = '.$objetivo->id.' AND eliminado = 0')->one();
                        if($configuracion_mes){
                            if($configuracion_mes->no_aplica == '0'){
                                $objetivos_array[] = $objetivo->objetivo;
                            }
                        }else{
                            $objetivos_array[] = $objetivo->objetivo;
                        }
                    }
                }
                $email = Yii::$app->mailer->compose('recordatorio_objetivo', [
                    'objetivos' => $objetivos_array,
                ])
                ->setTo($usuario->email)
                ->setFrom([Yii::$app->params['adminEmail'] => "Hiker11"])
                ->setSubject('Objetivos de '.$meses[ltrim($fecha_sep[1], '0')].' de '.$fecha_sep[0]);

                $email->send();
            }
        }
    }

    public function actionEnviarIniciativas(){
        $meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
        $fecha = date('Y-m-d');
        $fecha_sep = explode('-', $fecha);

        $fecha_inicio = date('Y-m-d', strtotime('Last Monday', time()));
        $fecha_fin = date('Y-m-d', strtotime('Next Sunday', time()));

        $fecha_inicio_sep = explode('-', $fecha_inicio);
        $fecha_fin_sep = explode('-', $fecha_fin);

        $inicio_semana = ltrim($fecha_inicio_sep[2], '0').' de '.$meses[ltrim($fecha_inicio_sep[1], '0')].' de '.$fecha_inicio_sep[0];
        $fin_semana = ltrim($fecha_fin_sep[2], '0').' de '.$meses[ltrim($fecha_fin_sep[1], '0')].' de '.$fecha_fin_sep[0];

        //Filtrar planeaciones entre fecha inicio y feca fin
        //Filtrar por responsables por distinct en objetivos
        //Foreach a los objetivos
        //Se busca la configuracion_mes por el id_plnaeacion_mes en base a planeacion_meses y el id_respuesta_objetivo
        //Se mete al array si es que aplica

        $planeaciones = Planeaciones::find()->where('fecha_inicio <= "'.date('Y-m-d').'" AND fecha_fin >= "'.date('Y-m-d').'" AND eliminado = 0')->all();
        foreach ($planeaciones as $planeacion) {
            $responsables = Iniciativas::find()->select(['iniciativas.id_responsable'])
            ->distinct()
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.fecha_inicio >= "'.$fecha_inicio.'" AND iniciativas.fecha_inicio <= "'.$fecha_fin.'" AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 AND respuestas_objetivos.seleccionado = 1')
            ->all();
            foreach ($responsables as $responsable) {
                $usuario = UsuariosClientes::findOne($responsable->id_responsable);
                $id_responsable = $usuario->id;

                $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
                ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
                ->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.id_responsable = '.$id_responsable.' AND iniciativas.fecha_inicio >= "'.$fecha_inicio.'" AND iniciativas.fecha_inicio <= "'.$fecha_fin.'" AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 AND respuestas_objetivos.seleccionado = 1')
                ->orderBy(['iniciativas.id' => SORT_ASC])
                ->all();

                if(count($iniciativas) > 0){
                    $email = Yii::$app->mailer->compose('recordatorio_iniciativa', [
                        'iniciativas' => $iniciativas,
                        'fecha_inicio' => $inicio_semana,
                        'fecha_fin' => $fin_semana,
                        'nombre' => $usuario->nombre,
                    ])
                    ->setTo($usuario->email)
                    ->setFrom([Yii::$app->params['adminEmail'] => "Hiker11"])
                    ->setSubject('Objetivos de '.$meses[ltrim($fecha_sep[1], '0')].' de '.$fecha_sep[0]);

                    $email->send();
                }
            }
        }
    }

    public function actionEnviarResultados(){
        $meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
        $fecha = date('Y-m-d');
        $fecha_sep = explode('-', $fecha);

        $fecha_inicio = date('Y-m-d', strtotime('Last Monday', time()));
        $fecha_fin = date('Y-m-d', strtotime('Next Sunday', time()));

        $fecha_inicio_sep = explode('-', $fecha_inicio);
        $fecha_fin_sep = explode('-', $fecha_fin);

        $inicio_semana = ltrim($fecha_inicio_sep[2], '0').' de '.$meses[ltrim($fecha_inicio_sep[1], '0')].' de '.$fecha_inicio_sep[0];
        $fin_semana = ltrim($fecha_fin_sep[2], '0').' de '.$meses[ltrim($fecha_fin_sep[1], '0')].' de '.$fecha_fin_sep[0];

        //Filtrar planeaciones entre fecha inicio y feca fin
        //Filtrar por responsables por distinct en objetivos
        //Foreach a los objetivos
        //Se busca la configuracion_mes por el id_plnaeacion_mes en base a planeacion_meses y el id_respuesta_objetivo
        //Se mete al array si es que aplica

        $planeaciones = Planeaciones::find()->where('fecha_inicio <= "'.date('Y-m-d').'" AND fecha_fin >= "'.date('Y-m-d').'" AND eliminado = 0')->all();
        foreach ($planeaciones as $planeacion) {
            $responsables = ResultadosIniciativas::find()->select(['resultados_iniciativas.id_responsable'])
            ->distinct()
            ->innerJoin('iniciativas', 'resultados_iniciativas.id_iniciativa = iniciativas.id')
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.fecha >= "'.$fecha_inicio.'" AND resultados_iniciativas.fecha <= "'.$fecha_fin.'" AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 AND respuestas_objetivos.seleccionado = 1')
            ->all();
            foreach ($responsables as $responsable) {
                $usuario = UsuariosClientes::findOne($responsable->id_responsable);
                $id_responsable = $usuario->id;

                $resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*'])
                ->innerJoin('iniciativas', 'resultados_iniciativas.id_iniciativa = iniciativas.id')
                ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
                ->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.id_responsable = '.$id_responsable.' AND resultados_iniciativas.fecha >= "'.$fecha_inicio.'" AND resultados_iniciativas.fecha <= "'.$fecha_fin.'" AND resultados_iniciativas.eliminado = 0 AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 AND respuestas_objetivos.seleccionado = 1')
                ->all();

                if(count($resultados) > 0){
                    $email = Yii::$app->mailer->compose('recordatorio_resultados', [
                        'resultados' => $resultados,
                        'fecha_inicio' => $inicio_semana,
                        'fecha_fin' => $fin_semana,
                    ])
                    ->setTo($usuario->email)
                    ->setFrom([Yii::$app->params['adminEmail'] => "Hiker11"])
                    ->setSubject('Objetivos de '.$meses[ltrim($fecha_sep[1], '0')].' de '.$fecha_sep[0]);

                    $email->send();
                }
            }
        }
    }

    public function actionReporte()
    {
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $planeacion_meses = PlaneacionMeses::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->orderBy(['ano' => SORT_ASC, 'mes' => SORT_ASC])->all();

        $cliente = \Yii::$app->user->getIdentity()->obtenerCliente();
        $opciones_perspectivas_ordenadas = PerspectivasTipoEmpresa::find()->where('id_tipo_empresa = '.$cliente->id_tipo_empresa.' AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
        $params = array();

        foreach ($opciones_perspectivas_ordenadas as $opcion_perspectiva_ordenada) {
            $params[] = $opcion_perspectiva_ordenada->id_perspectiva;
        }

        // if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
        //   $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC])->all();
        // } else {
        //   $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' AND seleccionado = 1 AND id_par = 0 AND id_responsable = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC])->all();
        // }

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

        // $iniciativas = Iniciativas::find()->select(['iniciativas.*'])->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->all();

        $ids_iniciativa = array();
        $ids_iniciativa[] = '0';
        $resultados_asignados = ResultadosIniciativas::find()->select(['resultados_iniciativas.id_iniciativa'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.id_responsable = '.\Yii::$app->user->getIdentity()->id.' AND respuestas_objetivos.eliminado = 0 AND iniciativas.eliminado = 0 AND resultados_iniciativas.eliminado = 0')->all();
        foreach ($resultados_asignados as $resultado_asignado) {
            $ids_iniciativa[] = $resultado_asignado->id_iniciativa;
        }

        if (\Yii::$app->user->getIdentity()->id_tipo_cliente == 1) {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('(respuestas_objetivos.id_planeacion = '.$planeacion->id.' OR iniciativas.id IN ('.implode(',', $ids_iniciativa).')) AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 and respuestas_objetivos.seleccionado = 1')
          // orderBy([new \yii\db\Expression('FIELD (id_perspectiva, ' . implode(',', $params) . ')'), 'orden' => SORT_ASC]);
            ->orderBy([new \yii\db\Expression('FIELD (respuestas_objetivos.id_perspectiva, '.implode(',', $params).')'), 'respuestas_objetivos.orden' => SORT_ASC])->all();

        } else {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
            ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
            ->where('(iniciativas.id_responsable = '.\Yii::$app->user->getIdentity()->id.' OR respuestas_objetivos.id_responsable = '.\Yii::$app->user->getIdentity()->id.') AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0 and respuestas_objetivos.seleccionado = 1')
            ->orderBy([new \yii\db\Expression('FIELD (respuestas_objetivos.id_perspectiva, '.implode(',', $params) . ')'), 'respuestas_objetivos.orden' => SORT_ASC, 'iniciativas.id' => SORT_ASC])->all();
        }

        $resultados = ResultadosIniciativas::find()->select(['resultados_iniciativas.*', 'iniciativas.nombre AS res_nom', 'iniciativas.id_respuesta_objetivo'])->innerJoin('iniciativas', 'iniciativas.id = resultados_iniciativas.id_iniciativa')->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')->where('respuestas_objetivos.id_planeacion = '.$planeacion->id.' AND resultados_iniciativas.eliminado = 0 AND resultados_iniciativas.fecha >= '.$planeacion->fecha_inicio.' AND iniciativas.eliminado = 0 AND respuestas_objetivos.eliminado = 0')->asArray()->all();
        $total_buenos = 0;
        foreach ($resultados as $resultado) {
            if($resultado['resultado'] == '1'){
             $total_buenos++;
            }
        }

        return $this->render('reporte', [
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
}
