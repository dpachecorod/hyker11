<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "secciones_analisis".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $pregunta_fija
 * @property string $explicacion
 * @property integer $eliminado
 */
class SeccionesAnalisis extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'secciones_analisis';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'instrucciones', 'preguntas'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'instrucciones' => 'Instrucciones',
            'preguntas' => 'Preguntas',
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