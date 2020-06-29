<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "parametros_vision".
 *
 * @property integer $id
 * @property string $pregunta_1
 * @property string $pregunta_2
 * @property string $pregunta_3
 * @property string $pregunta_4
 * @property string $pregunta_5
 * @property string $pregunta_6
 * @property string $pregunta_7
 * @property string $pregunta_8
 * @property integer $eliminado
 */
class ParametrosVision extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'parametros_vision';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['pregunta_1', 'pregunta_2', 'pregunta_3', 'pregunta_4', 'pregunta_5', 'pregunta_6', 'pregunta_7', 'pregunta_8'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pregunta_1' => 'Pregunta 1',
            'pregunta_2' => 'Pregunta 2',
            'pregunta_3' => 'Pregunta 3',
            'pregunta_4' => 'Pregunta 4',
            'pregunta_5' => 'Pregunta 5',
            'pregunta_6' => 'Pregunta 6',
            'pregunta_7' => 'Pregunta 7',
            'pregunta_8' => 'Pregunta 8',
            'eliminado' => 'Eliminado',
        ];
    }
}