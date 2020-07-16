<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sistemas".
 *
 * @property integer $id
 * @property string $descripcion
 * @property integer $eliminado
 */
class Sistemas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sistemas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }
}