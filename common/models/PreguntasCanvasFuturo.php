<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "preguntas_canvas_futuro".
 *
 * @property integer $id
 * @property integer $id_area
 * @property string $pregunta
 * @property integer $eliminado
 */
class PreguntasCanvasFuturo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'preguntas_canvas_futuro';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_area', 'eliminado'], 'integer'],
            [['pregunta'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_area' => 'ID area',
            'pregunta' => 'Pregunta',
            'eliminado' => 'Eliminado',
        ];
    }
}