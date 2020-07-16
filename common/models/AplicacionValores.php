<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "valores".
 *
 * @property integer $id
 * @property integer $id_valor
 * @property string $id_usuario
 * @property string $clientes
 * @property string $proveedores
 * @property string $colaboradores
 * @property integer $eliminado
 */

class AplicacionValores extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'aplicacion_valores';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_valor', 'id_usuario', 'eliminado'], 'integer'],
            [['clientes', 'proveedores', 'colaboradores'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_valor' => 'ID valor',
            'id_usuario' => 'ID usuario',
            'clientes' => 'Clientes',
            'proveedores' => 'Proveedores',
            'colaboradores' => 'Colaboradores',
            'eliminado' => 'Eliminado',
        ];
    }
}
