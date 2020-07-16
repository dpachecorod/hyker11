<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_areas_motor".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_area
 * @property string $descripcion
 * @property integer $eliminado
 */
class RespuestasAreasMotor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_areas_motor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_area', 'eliminado'], 'integer'],
            [['descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'ID planeación',
            'id_area' => 'ID área',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }
}