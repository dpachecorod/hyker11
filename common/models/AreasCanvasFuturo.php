<?php

namespace common\models;

use Yii;
use common\models\RespuestasCanvas;
// use common\models\RespuestasObjetivosCanvas;

/**
 * This is the model class for table "areas_canvas_futuro".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $pregunta_fija
 * @property string $explicacion
 * @property string $explicacion_eleccion
 * @property integer $eliminado
 */
class AreasCanvasFuturo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'areas_canvas_futuro';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'pregunta_fija', 'explicacion', 'explicacion_eleccion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'pregunta_fija' => 'Pregunta fija',
            'explicacion' => 'Explicacion',
            'explicacion_eleccion' => 'Explicacion elección',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerRespuestas(){
        $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerRespuestasNuevas(){
        $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.'  AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerRespuestasNuevasSelec(){
        $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND seleccionada = 1 AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerRespuestasNuevasGen(){
        $respuestas = RespuestasCanvasFuturo::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area = '.$this->id.' AND seleccionada = 1 AND eliminado = 0')->all();
        return $respuestas;
    }

    public function obtenerObjetivos(){
        $objetivos = RespuestasObjetivos::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area_canvas = '.$this->id.' AND seleccionado = 1 AND id_par = 0 AND eliminado = 0')->all();
        return $objetivos;
    }

    public function obtenerRespuestasObjCanv(){
        $respuestas = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area_canvas = '.$this->id.' AND eliminado = 0')->all();
        return $respuestas;
    }

    // public function obtenerRespuestasObjCanv(){
    //   $objetivos_canv = RespuestasObjetivosCanvas::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_area_canvas = '.$this->id.' AND eliminado = 0')->all();
    //   return $objetivos_canv;
    // }

    public function obtenerRespCanvSelec($id_canvas){
      $resp_canv = RespuestasCanvas::find()->where('id = '.$id_canvas.' AND seleccionada = 1 AND eliminado = 0')->one();

      if ($resp_canv) {
        return true;
      } else {
        return false;
      }
    }
}
