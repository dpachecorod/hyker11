<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "nosotros".
 *
 * @property integer $id
 * @property string $descripcion
 * @property string $puntos
 * @property integer $eliminado
 */
class Nosotros extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'nosotros';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['puntos', 'descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'descripcion' => 'Descripción',
            'puntos' => 'Puntos',
            'eliminado' => 'Eliminado',
        ];
    }
}