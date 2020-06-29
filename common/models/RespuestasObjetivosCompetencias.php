<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_objetivos_competencias".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_competencia
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property string $objetivo
 * @property integer $eliminado
 */
class RespuestasObjetivosCompetencias extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_objetivos_competencias';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_competencia', 'id_area_canvas', 'id_perspectiva', 'eliminado'], 'integer'],
            [['objetivo'], 'integer'],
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
            'id_competencia' => 'ID competencia',
            'id_area_canvas' => 'ID area canvas',
            'id_perspectiva' => 'ID perspectiva',
            'objetivo' => 'Objetivo',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerNombre()
    {
        $competencia = Competencias::findOne($this->id_competencia);
        if($competencia){
            return $competencia->descripcion;
        }else{
            return '';
        }
    }

    public function obtenerObjetivo()
    {
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 2 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->objetivo;
        }else{
            return '';
        }
    }

    public function obtenerIdAareaCanvas(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 2 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_area_canvas;
        }else{
            return $this->id_area_canvas;
        }
    }

    public function obtenerIdPerspectiva(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 2 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_perspectiva;
        }else{
            return $this->id_perspectiva;
        }
    }
}