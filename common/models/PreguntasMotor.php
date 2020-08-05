<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "preguntas_motor".
 *
 * @property integer $id
 * @property string $pregunta
 * @property string $instrucciones
 * @property integer $eliminado
 */
class PreguntasMotor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'preguntas_motor';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['pregunta', 'instrucciones'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pregunta' => 'Pregunta',
            'instrucciones' => 'Instrucciones',
            'eliminado' => 'Eliminado',
        ];
    }

    public function tieneInstrucciones(){
        if($this->instrucciones != ''){
            return 'Si';
        }
        return 'No';
    }
}