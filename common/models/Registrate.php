<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "registrate".
 *
 * @property integer $id
 * @property string $telefono
 * @property integer $eliminado
 */
class Registrate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'registrate';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['telefono'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'telefono' => 'Telefono',
            'eliminado' => 'Eliminado',
        ];
    }
}