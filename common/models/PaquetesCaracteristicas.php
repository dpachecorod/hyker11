<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "paquetes_caracteristicas".
 *
 * @property integer $id
 * @property integer $id_paquete
 * @property integer $id_caracteristica
 * @property integer $tipo
 * @property integer $eliminado
 */
class PaquetesCaracteristicas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'paquetes_caracteristicas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_paquete', 'id_caracteristica', 'tipo', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_paquete' => 'ID paquete',
            'id_caracteristica' => 'ID caracteristica',
            'tipo' => 'Tipo',
            'eliminado' => 'Eliminado',
        ];
    }
}