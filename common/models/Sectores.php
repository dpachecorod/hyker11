<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sectores".
 *
 * @property integer $id
 * @property string $nombre
 * @property string $ingresos
 * @property string $trabajadores
 * @property string $diagnostico
 * @property string $mi_min
 * @property string $pe_min
 * @property string $me_min
 * @property string $mi_max
 * @property string $pe_max
 * @property string $me_max
 * @property integer $eliminado
 */

class Sectores extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sectores';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'ingresos', 'trabajadores', 'diagnostico', 'mi_min', 'pe_min', 'me_min', 'mi_max', 'pe_max', 'me_max'], 'string'],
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
            'ingresos' => 'Ingresos',
            'trabajadores' => 'Trabajadores',
            'diagnostico' => 'Diagnostico',
            'mi_min' => 'Mi min',
            'pe_min' => 'Pe min',
            'me_min' => 'Me min',
            'mi_max' => 'Mi max',
            'pe_max' => 'Pe max',
            'me_max' => 'Me max',
            'eliminado' => 'Eliminado',
        ];
    }
}