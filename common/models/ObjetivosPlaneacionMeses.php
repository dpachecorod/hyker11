<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "objetivos_planeacion_meses".
 *
 * @property integer $id
 * @property integer $id_respuesta_objetivo
 * @property integer $id_planeacion_mes
 * @property string $valor
 * @property integer $eliminado
 */
class ObjetivosPlaneacionMeses extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'objetivos_planeacion_meses';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_respuesta_objetivo', 'id_planeacion_mes', 'eliminado'], 'integer'],
            [['valor'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_respuesta_objetivo' => 'Id respuesta objetivo',
            'id_planeacion_mes' => 'Id planeacion mes',
            'valor' => 'Valor',
            'eliminado' => 'Eliminado',
        ];
    }
}