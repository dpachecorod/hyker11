<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "promesas_marca".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property string $promesa
 * @property integer $eliminado
 */
class PromesasMarca extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'promesas_marca';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'eliminado'], 'integer'],
            [['promesa'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'ID planeacion',
            'promesa' => 'Promesa',
            'eliminado' => 'Eliminado',
        ];
    }
}