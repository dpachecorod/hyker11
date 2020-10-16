<?php
namespace common\models;

use Yii;

/**
 * This is the model class for table "clientes".
 *
 * @property integer $id
 * @property integer $id_unit
 * @property string $nombre
 * @property integer $precio
 * @property integer $trial_time
 * @property integer $max_users
 */
class Paquetes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'paquetes_susc';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'precio', 'trial_time', 'max_users', 'id_unit'], 'integer'],
            [['nombre','openpay_id'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'precio' => 'Precio Mensual',
            'nombre' => 'Nombre',
            'trial_time' => 'Prueba Gratis',
            'max_users' => 'Numero de usuarios',
            'id_unit' => 'Unidad de recurrencia'
        ];
    }
}    


