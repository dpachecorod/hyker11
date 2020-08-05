<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "preguntas_diagnostico".
 *
 * @property integer $id
 * @property integer $id_seccion
 * @property integer $orden
 * @property integer $insignia
 * @property integer $descripcion
 * @property integer $favorable
 * @property integer $desfavorable
 * @property integer $eliminado
 */
class PreguntasDiagnostico extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'preguntas_diagnostico';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['contestada', 'valor']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_seccion', 'orden', 'insignia', 'eliminado'], 'integer'],
            [['descripcion', 'favorable', 'desfavorable'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_seccion' => 'ID Seccion',
            'orden' => 'Orden',
            'insignia' => 'Insignia',
            'descripcion' => 'Descripcion',
            'favorable' => 'Favorable',
            'desfavorable' => 'Desfavorable',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerSeccion(){
        return SeccionesDiagnostico::findOne($this->id_seccion);
    }
}