<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_foda".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_area_foda
 * @property integer $id_padre
 * @property integer $id_area_canvas
 * @property integer $id_perspectiva
 * @property string $contenido
 * @property integer $eliminado
 */

class RespuestasFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_foda';
    }



    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_area_foda', 'id_padre', 'id_area_canvas', 'id_perspectiva', 'eliminado', 'seleccionada'], 'integer'],
            [['contenido'], 'string'],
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
            'id_area_foda' => 'Id area foda',
            'id_padre' => 'Id padre',
            'id_area_canvas' => 'Id area canvas',
            'id_perspectiva' => 'Id perspectiva',
            'contenido' => 'Contenido',
            'eliminado' => 'Eliminado',
            'seleccionada' => 'Seleccionada'
        ];
    }

    public function seleccionadaObjetivos()
    {
        $existe = RespuestasObjetivosFoda::find()->where('id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND id_respuesta_foda = '.$this->id.' AND eliminado = 0')->one();
        if($existe){
            $seleccionada = RespuestasFoda::find()->where('id = '.$existe->id_respuesta_foda.' AND eliminado = 0')->one();
            if($seleccionada->seleccionada == 1)
                return true;
            else
                return false;
        }else{
            return false;
        }
    }

    public function obtenerCanvas(){
        $canvas = AreasCanvas::findOne($this->id_area_canvas);
        return $canvas;
    }

    public function obtenerPerspectiva(){
        $perspectiva = PerspectivasAnalisis::findOne($this->id_perspectiva);
        return $perspectiva;
    }
}
