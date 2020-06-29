<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "parametros_valores".
 *
 * @property integer $id
 * @property integer $micro_valores
 * @property integer $peque_valores
 * @property integer $media_valores
 * @property integer $eliminado
 */
class ParametrosValores extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'parametros_valores';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'micro_valores', 'peque_valores', 'media_valores', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'micro_valores' => 'Micro valores',
            'peque_valores' => 'Peque valores',
            'media_valores' => 'Media valores',
            'eliminado' => 'Eliminado',
        ];
    }
}