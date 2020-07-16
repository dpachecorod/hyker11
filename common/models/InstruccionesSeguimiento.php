<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "instrucciones_seguimiento".
 *
 * @property integer $id
 * @property string $objetivo
 * @property string $indicador
 * @property string $meta
 * @property string $mes
 * @property string $total
 * @property integer $eliminado
 */
class InstruccionesSeguimiento extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'instrucciones_seguimiento';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['objetivo', 'indicador', 'meta', 'mes', 'total'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'objetivo' => 'Objetivo',
            'indicador' => 'Indicador',
            'meta' => 'Meta',
            'mes' => 'Mes',
            'total' => 'Total',
            'eliminado' => 'Eliminado',
        ];
    }

  
}
