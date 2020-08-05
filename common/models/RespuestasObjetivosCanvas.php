<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_objetivos_canvas".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_respuesta_canvas_futuro
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property integer $eliminado
 */
class RespuestasObjetivosCanvas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_objetivos_canvas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_respuesta_canvas_futuro', 'id_area_canvas', 'id_perspectiva', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'ID planeacion',
            'id_respuesta_canvas_futuro' => 'ID respuesta canvas futuro',
            'id_area_canvas' => 'ID area canvas',
            'id_perspectiva' => 'ID perspectiva',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerNombre()
    {
        $canvas = RespuestasCanvasFuturo::findOne($this->id_respuesta_canvas_futuro);
        if($canvas){
            return $canvas->respuesta;
        }else{
            return '';
        }
    }

    public function obtenerObjetivo()
    {
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 1 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->objetivo;
        }else{
            return '';
        }
    }

    public function obtenerIdAareaCanvas(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 1 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_area_canvas;
        }else{
            return $this->id_area_canvas;
        }
    }

    public function obtenerIdPerspectiva(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 1 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_perspectiva;
        }else{
            return $this->id_perspectiva;
        }
    }
}