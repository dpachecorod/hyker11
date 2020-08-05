<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "areas_foda".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $explicacion_1
 * @property string $explicacion_2
 * @property string $color
 * @property string $icono
 * @property integer $eliminado
 */
class AreasFoda extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'areas_foda';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['total_respuestas']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'explicacion_1', 'explicacion_2', 'color', 'icono'], 'string'],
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
            'explicacion_1' => 'Explicación 1',
            'explicacion_2' => 'Explicación 2',
            'color' => 'Color',
            'icono' => 'Icono',
            'eliminado' => 'Eliminado',
        ];
    }
}