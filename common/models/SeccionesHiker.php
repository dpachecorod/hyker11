<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "secciones_hiker".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $titulo
 * @property string $instrucciones
 * @property integer $eliminado
 */
class SeccionesHiker extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'secciones_hiker';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'titulo', 'instrucciones'], 'string'],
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
            'instrucciones' => 'Instrucciones',
            'eliminado' => 'Eliminado',
        ];
    }
}