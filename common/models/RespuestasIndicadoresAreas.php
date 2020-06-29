<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_indicadores_areas".
 *
 * @property integer $id
 * @property integer $id_respuesta_area
 * @property integer $id_indicador
 * @property string $indicador
 * @property integer $orden
 * @property integer $eliminado
 */
class RespuestasIndicadoresAreas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_indicadores_areas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_respuesta_area', 'id_indicador', 'orden', 'eliminado'], 'integer'],
            [['indicador'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_respuesta_area' => 'ID respuesta area',
            'id_indicador' => 'ID indicador',
            'indicador' => 'Indicador',
            'orden' => 'Órden',
            'eliminado' => 'Eliminado',
        ];
    }
}