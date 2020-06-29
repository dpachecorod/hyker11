<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "parametros_mision".
 *
 * @property integer $id
 * @property string $pregunta_1
 * @property string $pregunta_2
 * @property string $pregunta_3
 * @property string $pregunta_4
 * @property string $instrucciones_mision
 * @property string $preguntas_mision
 * @property string $instrucciones_proposito
 * @property string $preguntas_proposito
 * @property integer $eliminado
 */
class ParametrosMision extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'parametros_mision';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['pregunta_1', 'pregunta_2', 'pregunta_3', 'pregunta_4', 'instrucciones_mision', 'preguntas_mision', 'instrucciones_proposito', 'preguntas_proposito'], 'string'],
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
            'instrucciones_mision' => 'Instrucciones mision',
            'preguntas_mision' => 'Preguntas mision',
            'instrucciones_proposito' => 'Instrucciones proposito',
            'preguntas_proposito' => 'Preguntas proposito',
            'eliminado' => 'Eliminado',
        ];
    }

    public function tieneInstruccionesMision(){
        if($this->instrucciones_mision != ''){
            return 'Si';
        }
        return 'No';
    }

    public function tieneInstruccionesProposito(){
        if($this->instrucciones_proposito != ''){
            return 'Si';
        }
        return 'No';
    }
}