<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "competidores".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $orden
 * @property string $nombre
 * @property integer $eliminado
 */
class Competidores extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'competidores';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'orden', 'eliminado'], 'integer'],
            [['nombre'], 'string'],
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
            'orden' => 'Orden',
            'nombre' => 'Nombre',
            'eliminado' => 'Eliminado',
        ];
    }
}