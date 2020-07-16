<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_proposito".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property string $pregunta_1
 * @property string $pregunta_2
 * @property string $pregunta_3
 * @property string $pregunta_4
 * @property string $pregunta_5
 * @property string $pregunta_6
 * @property integer $eliminado
 */
class RespuestasProposito extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_proposito';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'eliminado'], 'integer'],
            [['pregunta_1', 'pregunta_2', 'pregunta_3', 'pregunta_4', 'pregunta_5', 'pregunta_6'], 'string'],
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
            'pregunta_5' => 'Pregunta 5',
            'pregunta_6' => 'Pregunta 6',
            'eliminado' => 'Eliminado',
        ];
    }
}