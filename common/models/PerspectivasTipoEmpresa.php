<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "perspectivas_tipo_empresa".
 *
 * @property integer $id
 * @property integer $id_tipo_empresa
 * @property integer $id_perspectiva
 * @property integer $orden
 * @property integer $eliminado
 */
class PerspectivasTipoEmpresa extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'perspectivas_tipo_empresa';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_tipo_empresa', 'id_perspectiva', 'orden', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_tipo_empresa' => 'Id tipo empresa',
            'id_perspectiva' => 'Id perspectiva',
            'orden' => 'Orden',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerNombre(){
        $perspectiva = PerspectivasAnalisis::findOne($this->id_perspectiva);
        return $perspectiva->nombre;
    }
}