<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_vision".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property string $vision_25
 * @property string $vision_5
 * @property string $pregunta_1
 * @property string $pregunta_2
 * @property string $pregunta_3
 * @property string $pregunta_4
 * @property string $pregunta_5
 * @property string $vision
 * @property integer $eliminado
 */
class RespuestasVision extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_vision';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'eliminado'], 'integer'],
            [['pregunta_1', 'pregunta_2', 'pregunta_3', 'pregunta_4', 'vision'], 'string'],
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
            'pregunta_1' => 'Pregunta 1',
            'pregunta_2' => 'Pregunta 2',
            'pregunta_3' => 'Pregunta 3',
            'pregunta_4' => 'Pregunta 4',
            'vision' => 'Vision',
            'eliminado' => 'Eliminado',
        ];
    }
}