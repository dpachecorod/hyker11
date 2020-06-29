<?php
namespace common\components;

use Yii;
use yii\web\Controller;

use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use yii\data\ActiveDataProvider;

use common\models\DiagnosticosEmpresariales;
use common\models\SeccionesDiagnostico;
use common\models\PreguntasDiagnostico;
use common\models\RespuestasDiagnostico;
use common\models\UsuariosClientes;

use common\models\PreguntasCanvas;
use common\models\RespuestasCanvas;

use common\models\RespuestasAnalisis;

use common\models\RespuestasFoda;

use common\models\Competencias;

use common\models\RespuestasMision;
use common\models\RespuestasProposito;

use common\models\RespuestasVision;

use common\models\Valores;
use yii\db\Query;

use common\models\RespuestasAreasMotor;
use common\models\RespuestasIndicadoresAreas;

use common\models\RespuestasCanvasFuturo;

use common\models\RespuestasObjetivos;
use common\models\Clientes;

use yii\base\Exception;
/**
 * Site controller
 */
class Validaciones
{
  /*
  1.- Cada una de las siguientes funciones valida que exista información guardada
  en las secciones antes de poder avanzar a la siguiente.

  2.- Cada función recibe de parámetro el "tipo" si es de tipo 1 redirecciona a las vistas,
  si es de tipo 2 devuelve los resultados para hacer un "render" en el controlador.

  */
  public static function diagEmp($tipo){
    /* Existe un número total de preguntas y un número total de respuestas,
    se comparan ambos y si todas están contestadas, se puede pasar a la siguiente
    sección, con base en la planeación, id usuario y el id del cliente. */
    $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
    $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();

    if($diagnostico){
        if($diagnostico->id_usuario == \Yii::$app->user->getIdentity()->id){

          $total_preguntas = PreguntasDiagnostico::find()->select(['pregutas_diagnostico.*'])->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$diagnostico->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->count();
          $total_respuestas = RespuestasDiagnostico::find()->where('id_diagnostico = '.$diagnostico->id.' AND contestada = 1 AND eliminado = 0')->count();

          if ($tipo == 1) {
            if(($total_preguntas - $total_respuestas) <= 0){
                return Yii::$app->response->redirect(['/canvas/instrucciones']);
            } else {
              return Yii::$app->response->redirect(['/diagnostico/cuestionario?id='.$diagnostico->id]);
            }
          } else {
              return ($total_preguntas - $total_respuestas);
          }
       }
   } else {
      return Yii::$app->response->redirect(['diagnostico/instrucciones']);
   }
 }

 public static function canvas($tipo){
   /* Se va a validar que de las 9 áreas de canvas, exista al menos una respuesta
   seleccionada (Respuestas_canvas), con base en la planeación a la que pertenece
   el usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $cont_resp = 0;

   for ($i=0; $i < 9; $i++) {
     $resp_canvas = RespuestasCanvas::find()->where('id_planeacion = '.$planeacion->id.' and id_area = '.($i+1).' and eliminado = 0 and seleccionada = 1')->one();
     if ($resp_canvas)
      $cont_resp++;
   }

   if ($tipo == 1) {
     //if ($cont_resp == 9) {
     if ($cont_resp > 0) {
       Yii::$app->response->redirect(['/analisis/instrucciones']);
     } else {
       Yii::$app->response->redirect(['/canvas/lienzo']);
     }
   } else {
    if($cont_resp > 0){
      return 0;
    }else{
      return 1;
     //return (9 - $cont_resp);
    }
   }
 }

 public static function analisis($tipo){
   /* Existen 4 secciones en la tabla de Respuestas_Análisis, si existe al menos un
   registro para cada una de las secciones, se puede pasar a la siguiente sección,
   con base en el ID de usuario.*/
   $userID = \Yii::$app->user->getIdentity()->id;

   $bandera = 0;
   for ($i=0; $i <4 ; $i++) {
     $resp = RespuestasAnalisis::find()->where('id_seccion = '.($i+1).' AND user_id = '.$userID.' AND eliminado = 0')->all();
     if ($resp)
       $bandera++;
   }

   if ($tipo == 1) {
     if ($bandera == 4) {
       return Yii::$app->response->redirect(['/foda/instrucciones']);
     } else {
       return Yii::$app->response->redirect(['/analisis/panel']);
     }
   } else {
     return $bandera;
   }
 }

 public static function foda($tipo){
   /* Se busca que existan respuestas en la tabla "respuestas_foda" que toma
   4 áreas, revisamos que exista al menos una respuesta a cada área,
   tomando en cuenta la planeación a la que pertenece el usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $tAreas = 0;

   for ($i=0; $i < 4; $i++) {
     $respuestas = RespuestasFoda::find()->where('id_planeacion = '.($planeacion->id).' AND id_area_foda = '.($i+1).' AND eliminado = 0')->one();
     if ($respuestas)
       $tAreas++;
   }

   $tAreas = 1;
   if ($tipo == 1) {
     //if ($tAreas == 4) {
     if ($tAreas > 0) {
       Yii::$app->response->redirect(['/competencias/instrucciones']);
     } else {
       Yii::$app->response->redirect(['/foda/panel']);
     }
   } else {
     if ($tAreas > 0) {
      return 4;
    }else{
      return 0;
    }
    //return $tAreas;
   }
 }

 public static function competencias($tipo){
   /* En la tabla Competencias se encuentra un atributo llamado "tipo" con 4 posibilidades
   de respuesta, se validará que exista al menos un registro para cada uno de los 4 tipos
   con base en la planeacion de cada usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $cTipo = 0;

   for ($i=0; $i < 4; $i++) {
     $comp = Competencias::find()->where('id_planeacion = '.$planeacion->id.' AND tipo = '.($i+1).' AND eliminado = 0')->one();
     if ($comp)
        $cTipo++;
   }

   if ($tipo == 1) {
     if ($cTipo == 4) {
       Yii::$app->response->redirect(['/mision/instrucciones']);
     } else {
       Yii::$app->response->redirect(['/competencias/clientes']);
     }
   } else {
     return $cTipo;
   }
 }

 public static function mision($tipo){
   /* -Esta validación se hará de 2 tablas (Respuestas_Mision y Respuestas_Proposito)
   donde se revisará que exista al menos un registro en cada una, con base en la
   planeación a la que pertenece el usuario.
   -En esta ocasión retornaremos TRUE si existen registros en ambas tablas y
   FALSE si no es así. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $mision = RespuestasMision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();
   $proposito = RespuestasProposito::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();


   if ($tipo == 1) {
     // if($mision && $proposito){
       Yii::$app->response->redirect(['/vision/instrucciones']);
     // } else {
     //   Yii::$app->response->redirect(['/mision/proposito']);
     // }
   } else {
     // if($mision && $proposito){
       return true;
     // } else {
     //   return false;
     // }
   }
 }

 public static function vision($tipo){
   /* Se busca en la tabla "Respuestas_vision" que exista un registro con el
   id_planeacion de acuerdo al usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $vision = RespuestasVision::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->one();

   if ($tipo == 1) {
     if($vision){
       Yii::$app->response->redirect(['/valores/instrucciones']);
     } else {
       Yii::$app->response->redirect(['/vision/vision']);
     }
   } else {
     if($vision){
       return true;
     } else {
       return false;
     }
   }
 }

 public static function valores($tipo){
   /* Existe una tabla donde se almacenan los valores existentes, se va a revisar
   que exista al menos una respuesta (en tabla aplicacion_valores) para cada valor
   existente, mediante la planeación y el id de usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $valores = Valores::find()->where('id_planeacion = '.$planeacion->id.' AND eliminado = 0')->all();
   $a = true;
   $query = new Query;
     $query->select([
             'av.id','av.id_valor','v.valor'])
         ->from('aplicacion_valores av')
         ->join('INNER JOIN', 'valores v',
                     'av.id_valor = v.id')
         ->where('av.id_usuario = '.\Yii::$app->user->getIdentity()->id)
         ->andwhere('av.clientes != "" AND av.proveedores != "" AND av.colaboradores != ""');
     $command = $query->createCommand();
     $model = $command->queryAll();

     if ($valores) {
       if ($tipo == 1) {
         // if (count($model) >= count($valores)) {
           Yii::$app->response->redirect(['/motor/instrucciones']);
         // } else {
         //   Yii::$app->response->redirect(['/valores/resumen']);
         // }
       } else {
         // if(count($model) >= count($valores)){
           return true;
         // } else {
         //   return false;
         // }
       }
     }
 }

 public static function motor($tipo){
   /* Se va revisar que exista al menos un área seleccionada (áreas_motor), después
   se revisará que exista al menos un indicador en amarillo (orden = 1) por cada
   área seleccionada previamente (respuestas_indicador_area), tomando en cuenta
   la planeación a la que pertenece el usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $resp_areas_motor = RespuestasAreasMotor::find()->where('id_planeacion = '.$planeacion->id.' and id_area != 0 and eliminado = 0')->all();

   $query = new Query;
     $query->select([
             'ram.id','ram.descripcion', 'ram.id_area', 'ria.id', 'ria.id_indicador',
             'ria.indicador', 'ria.orden'])
         ->from('respuestas_areas_motor ram')
         ->join('INNER JOIN', 'respuestas_indicadores_areas ria',
                     'ram.id = ria.id_respuesta_area')
         ->where('ram.id_planeacion = '.$planeacion->id.' and ram.eliminado = 0')
         ->andwhere('(ria.orden = 1 or ria.orden = 2) and ria.eliminado = 0');
     $command = $query->createCommand();
     $model = $command->queryAll();

    if ($tipo == 1) {
      if ((count($resp_areas_motor) == count($model)) && (count($resp_areas_motor) > 0 && count($model) > 0) ) {
        Yii::$app->response->redirect(['/canvas-futuro/instrucciones']);
      } else {
        Yii::$app->response->redirect(['/motor/motor']);
      }
    } else {
      if ((count($resp_areas_motor) == count($model)) && (count($resp_areas_motor) > 0 && count($model) > 0) ) {
        return true;
      } else {
        return false;
      }
    }
 }

 public static function canvasFuturo($tipo){
   /* Se validará primero que el cliente tenga definido un tipo de empresa con
   o sin fines de lucro (id_tipo_empresa != 0) después, que en la tabla
   Respuestas_canvas_futuro exista al menos una respuesta seleccionada para cada
   una de las 9 áreas tomando en cuenta la planeación a la que pertenece el usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $tipo_empresa = Clientes::find()->where('id = '.\Yii::$app->user->getIdentity()->id_cliente.' and id_tipo_empresa != 0 and eliminado = 0')->one();
   $cont_areas = 0;

   for ($i=0; $i < 9; $i++) {
     $resp_cf = RespuestasCanvasFuturo::find()->where('id_planeacion = '.$planeacion->id.' and id_area = '.($i+1).' and eliminado = 0 and seleccionada = 1')->one();
     if ($resp_cf)
      $cont_areas++;
   }

   if ($tipo_empresa) {
     if ($tipo == 1) {
       //if ($cont_areas == 9) {
       if ($cont_areas > 0) {
         Yii::$app->response->redirect(['/objetivos/instrucciones']);
       } else {
         Yii::$app->response->redirect(['/canvas-futuro/general']);
       }
     } else {
       //if ($cont_areas == 9) {
       if ($cont_areas > 0) {
         return true;
       } else {
         return false;
       }
     }
   }
 }

 public static function objetivos($tipo){
   /* Se validará primero que el cliente tenga definido un tipo de empresa con
   o sin fines de lucro (id_tipo_empresa != 0) después, que exista al menos un
   registro en la tabla RespuestasObjetivos con base en la planeación a la que
   pertenece el usuario. */
   $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
   $tipo_empresa = Clientes::find()->where('id = '.\Yii::$app->user->getIdentity()->id_cliente.' and id_tipo_empresa != 0 and eliminado = 0')->one();
   $resp_objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.$planeacion->id.' and eliminado = 0')->one();

   if ($tipo_empresa) {
     if ($tipo == 1) {
       if ($resp_objetivos) {
         Yii::$app->response->redirect(['/seguimiento/calendario']);
       } else {
         Yii::$app->response->redirect(['/objetivos/desarrollo']);
       }
     } else {
       if ($resp_objetivos) {
         return true;
       } else {
         return false;
       }
     }
   }
 }
}
