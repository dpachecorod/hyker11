<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "permisos".
 *
 * @property integer $id
 * @property integer $id_tipo_usuario
 * @property integer $id_funcion
 * @property integer $eliminado
 */
class Permisos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'permisos';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_tipo_usuario', 'id_funcion', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_tipo_usuario' => 'ID Tipo de usuario',
            'id_funcion' => 'ID Funcion',
            'eliminado' => 'Eliminado',
        ];
    }
}