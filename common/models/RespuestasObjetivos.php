<?php

namespace common\models;

use Yii;
use yii\db\Query;

/**
 * This is the model class for table "respuestas_objetivos".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $tipo_procedencia
 * @property integer $id_respuesta_procedencia
 * @property string $objetivo
 * @property string $definicion
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property integer $id_par
 * @property integer $id_padre
 * @property integer $seleccionado
 * @property integer $orden
 * @property integer $tipo_indicador
 * @property string $indicador
 * @property string $comentarios_indicador
 * @property string $meta_global
 * @property integer $duracion
 * @property integer $id_responsable
 * @property integer $eliminado
 */
class RespuestasObjetivos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_objetivos';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'tipo_procedencia', 'id_respuesta_procedencia', 'id_area_canvas', 'id_perspectiva', 'id_par', 'id_padre', 'seleccionado', 'orden', 'tipo_indicador', 'duracion', 'id_responsable', 'id_usuario', 'eliminado'], 'integer'],
            [['objetivo', 'definicion', 'indicador', 'comentarios_indicador', 'meta_global'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id',
            'id_planeacion' => 'Id planeacion',
            'tipo_procedencia' => 'Tipo procedencia',
            'id_respuesta_procedencia' => 'Id respuesta procedencia',
            'objetivo' => 'Objetivo',
            'definicion' => 'Definicion',
            'id_area_canvas' => 'Id area canvas',
            'id_perspectiva' => 'Id perspectiva',
            'id_par' => 'Id par',
            'id_padre' => 'Id padre',
            'seleccionado' => 'Seleccionado',
            'orden' => 'Orden',
            'tipo_indicador' => 'Tipo indicador',
            'indicador' => 'Indicador',
            'comentarios_indicador' => 'Comentarios indicador',
            'meta_global' => 'Meta global',
            'duracion' => 'Duracion',
            'id_responsable' => 'Id responsable',
            'id_usuario' => 'Id usuario',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerCanvas()
    {
        $canvas = AreasCanvas::findOne($this->id_area_canvas);
        return $canvas->nombre;
    }

    public function obtenerBSC()
    {
        $bsc = PerspectivasAnalisis::findOne($this->id_perspectiva);
        return $bsc->nombre;
    }

    public function obtenerNombre()
    {
        if($this->tipo_procedencia == '1'){
            $respuesta = RespuestasObjetivosCanvas::findOne($this->id_respuesta_procedencia);
            $respuesta_canvas_futuro = RespuestasCanvasFuturo::findOne($respuesta->id_respuesta_canvas_futuro);
            return $respuesta_canvas_futuro->respuesta;
        }

        if($this->tipo_procedencia == '2'){
            $respuesta = RespuestasObjetivosCompetencias::findOne($this->id_respuesta_procedencia);
            $competencia = Competencias::findOne($respuesta->id_competencia);
            return $competencia->descripcion;
        }

        if($this->tipo_procedencia == '3'){
            $respuesta = RespuestasObjetivosFoda::findOne($this->id_respuesta_procedencia);
            return $respuesta->nombre;
        }
    }

    public function obtenerIniciativas()
    {
      /* Si el usuario es de tipo Colaborador, se traerán las iniciativas de las que
      él es responsable, aún cuando pertenezcan a un objetivo del cuál él no es responsable,
      además de las iniciativas de las que él no es responsable pero es responsable de los objetivos. */
      $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;
        if ($tipo_usuario == 1) {
          $iniciativas = Iniciativas::find()->where('id_respuesta_objetivo = '.$this->id.' AND eliminado = 0')->all();
          return $iniciativas;
        } else {
          $iniciativas = Iniciativas::find()->select(['iniciativas.*'])
                ->innerJoin('respuestas_objetivos', 'respuestas_objetivos.id = iniciativas.id_respuesta_objetivo')
                ->where('iniciativas.id_respuesta_objetivo = '.$this->id.' and (iniciativas.id_responsable = '.\Yii::$app->user->getIdentity()->id.' or respuestas_objetivos.id_responsable = '.\Yii::$app->user->getIdentity()->id.') and iniciativas.eliminado = 0 and respuestas_objetivos.eliminado = 0')
                ->all();

          return $iniciativas;
        }


        // $iniciativas = Iniciativas::find()->where('id_respuesta_objetivo = '.$this->id.' AND eliminado = 0')->all();
        // return $iniciativas;
    }

    public function obtenerObjetivosProp(){
      $tipo_usuario = \Yii::$app->user->getIdentity()->id_tipo_cliente;

      $objetivos = RespuestasObjetivos::find()->where('id = '.$this->id.' AND id_responsable = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->all();
    }

    public function obtenerIdObjetivo(){
        $perspectiva = PerspectivasAnalisis::findOne($this->id_perspectiva);
        if($perspectiva){
            $objetivos_en_cero = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_perspectiva = '.$perspectiva->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->count();
            if($objetivos_en_cero == 0){
                return substr($perspectiva->nombre, 0, 1).$this->orden;
            }else{
                $id_falso = 0;
                $objetivos_ordenables = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_perspectiva = '.$perspectiva->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->orderBy(['orden' => SORT_ASC])->all();
                foreach ($objetivos_ordenables as $key_objetivo => $objetivo_ordenable) {
                    if($objetivo_ordenable->id == $this->id){
                        $id_falso = $key_objetivo + 1;
                    }
                }
                return substr($perspectiva->nombre, 0, 1).$id_falso;
            }
        }else{
            return '-';
        }
    }

    public function obtenerDisponibilidad($mes, $ano){
        if($this->duracion > 0 && $this->tipo_indicador != '0' && $this->indicador != ''){
            if($this->meta_global != '' || ($this->meta_global == '' && $this->tipo_indicador == '3')){
                $ano_actual = date('Y');
                $mes_actual = date('n');
                if($ano < $ano_actual){
                    return true;
                }else{
                    if($ano == $ano_actual){
                        if($mes <= $mes_actual){
                            return true;
                        }else{
                            return false;
                        }
                    }else{
                        return false;
                    }
                }
            }
        }else{
            return false;
        }
    }

    public function obtenerValor($id_planeacion_mes){
        $valor = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$this->id.' AND id_planeacion_mes = '.$id_planeacion_mes.' AND eliminado = 0')->one();
        if($valor){
            return $valor->valor;
        }else{
            return '';
        }
    }

    public function obtenerStatusValor($id_planeacion_mes){
        $valor = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$this->id.' AND id_planeacion_mes = '.$id_planeacion_mes.' AND eliminado = 0')->one();
        if($valor){
            $configuracion = ConfiguracionMeses::find()->where('id_planeacion_mes = '.$id_planeacion_mes.' AND id_respuesta_objetivo = '.$this->id.' AND eliminado = 0')->one();
            if($configuracion){
                if(is_numeric($valor->valor)){
                    if($this->tipo_indicador != '3'){
                        if($valor->valor <= $configuracion->fin_g){
                            return 'grave';
                        }else{
                            if($valor->valor <= $configuracion->fin_r){
                              if ($id_planeacion_mes == 0) {
                                $cont_objetivos = ObjetivosPlaneacionMeses::find()->where('id_respuesta_objetivo = '.$this->id.' AND id_planeacion_mes != 0 AND eliminado = 0')->all();
                                $resp_obj = RespuestasObjetivos::find()->where('id = '.$this->id.' and eliminado = 0')->one();

                                if($resp_obj->duracion == count($cont_objetivos))
                                  return 'normal';
                                else
                                  return '';

                              } else {
                                return 'normal';
                              }
                            }else{
                                return 'bueno';
                            }
                        }
                    }else{
                        if($valor->valor == $configuracion->inicio_g){
                            return 'grave';
                        }

                        if($valor->valor == $configuracion->inicio_e){
                            return 'bueno';
                        }
                    }
                }else{
                    return '';
                }
            }else{
                return '';
            }
        }else{
            return '';
        }
    }

    public function obtenerAplica($id_planeacion_mes){
        $configuracion = ConfiguracionMeses::find()->where('id_planeacion_mes = '.$id_planeacion_mes.' AND id_respuesta_objetivo = '.$this->id.' AND eliminado = 0')->one();
        if($configuracion){
            if($configuracion->no_aplica == '0'){
                return true;
            }else{
                return false;
            }
        }else{
            return true;
        }
    }

    public function obtenerOrigen(){
        $configuracion = ConfiguracionMeses::find()->where('id_planeacion_mes = 0 AND id_respuesta_objetivo = '.$this->id.' AND eliminado = 0')->one();
        if($configuracion){
            return $configuracion->origen;
        }else{
            return '0';
        }
    }

    public function obtenerResponsable(){
        $usuario = UsuariosClientes::findOne($this->id_responsable);
        if($usuario)
            return $usuario->nombre.' '.$usuario->apellido;
        else
            return '';
    }
}
