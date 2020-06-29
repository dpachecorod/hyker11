<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "relaciones_objetivos".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_origen
 * @property integer $id_destino
 * @property integer $tipo_relacion
 * @property integer $eliminado
 */
class RelacionesObjetivos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'relaciones_objetivos';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_origen', 'id_destino', 'tipo_relacion', 'eliminado'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion' => 'id_planeacion',
            'id_origen' => 'id_origen',
            'id_destino' => 'id_destino',
            'tipo_relacion' => 'tipo_relacion',
            'eliminado' => 'Eliminado',
        ];
    }
}