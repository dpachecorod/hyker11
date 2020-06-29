<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_objetivos_foda".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_respuesta_foda
 * @property integer $id_area_foda
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property integer $id_par
 * @property integer $id_padre
 * @property string $nombre
 * @property string $accion
 * @property integer $eliminado
 */
class RespuestasObjetivosFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_objetivos_foda';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_respuesta_foda', 'id_area_foda', 'id_area_canvas', 'id_perspectiva', 'id_par', 'id_padre', 'eliminado'], 'integer'],
            [['nombre', 'accion'], 'string'],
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
            'id_respuesta_foda' => 'ID respuesta canvas futuro',
            'id_area_foda' => 'ID area foda',
            'id_area_canvas' => 'ID area canvas',
            'id_perspectiva' => 'ID perspectiva',
            'id_par' => 'ID par',
            'id_padre' => 'ID padre',
            'nombre' => 'Nombre',
            'accion' => 'Acción',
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

    public function obtenerObjetivo()
    {
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 3 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->objetivo;
        }else{
            return '';
        }
    }

    public function obtenerIdAareaCanvas(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 3 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_area_canvas;
        }else{
            return $this->id_area_canvas;
        }
    }

    public function obtenerIdPerspectiva(){
        $objetivo = RespuestasObjetivos::find()->where('id_respuesta_procedencia = '.$this->id.' AND tipo_procedencia = 3 AND id_usuario = '.\Yii::$app->user->getIdentity()->id.' AND eliminado = 0')->one();
        if($objetivo){
            return $objetivo->id_perspectiva;
        }else{
            return $this->id_perspectiva;
        }
    }
}