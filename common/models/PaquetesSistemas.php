<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "paquetes_sistemas".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $color
 * @property integer $eliminado
 */
class PaquetesSistemas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'paquetes_sistemas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'color'], 'string'],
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
            'color' => 'Color',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerNumeroAciertos()
    {
        return PaquetesCaracteristicas::find()->where('id_paquete = '.$this->id.' AND tipo  = 1 AND eliminado = 0')->count();
    }

    public function obtenerNumeroFaltas()
    {
        return PaquetesCaracteristicas::find()->where('id_paquete = '.$this->id.' AND tipo  = 0 AND eliminado = 0')->count();
    }
}