<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "areas_competencias".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $descripcion
 * @property integer $eliminado
 */
class AreasCompetencias extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'areas_competencias';
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'descripcion'], 'string'],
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
            'descripcion' => 'Descripción',
            'eliminado' => 'Eliminado',
        ];
    }
}