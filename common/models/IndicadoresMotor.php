<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "indicadores_motor".
 *
 * @property integer $id
 * @property integer $id_area
 * @property string $nombre
 * @property integer $eliminado
 */
class IndicadoresMotor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'indicadores_motor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_area', 'eliminado'], 'integer'],
            [['nombre'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_area' => 'ID área',
            'nombre' => 'Nombre',
            'eliminado' => 'Eliminado',
        ];
    }

    public function estaChecada($id_area){
        $respuesta = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$id_area.' AND id_indicador = '.$this->id.' AND eliminado = 0')->one();
        return $respuesta;
    }

    public function verOrden($id_area){
        $respuesta = RespuestasIndicadoresAreas::find()->where('id_respuesta_area = '.$id_area.' AND id_indicador = '.$this->id.' AND eliminado = 0')->one();
        if(isset($respuesta)) 
            return $respuesta->orden; 
        else 
            return [];
    }
}