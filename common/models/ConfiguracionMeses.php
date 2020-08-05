<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "configuracion_meses".
 *
 * @property integer $id
 * @property integer $id_planeacion_mes
 * @property integer $id_respuesta_objetivo
 * @property string $inicio_g
 * @property string $fin_g
 * @property string $inicio_r
 * @property string $fin_r
 * @property string $inicio_e
 * @property string $fin_e
 * @property string $no_aplica
 * @property integer $origen
 * @property integer $eliminado
 */
class ConfiguracionMeses extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'configuracion_meses';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion_mes', 'id_respuesta_objetivo', 'no_aplica', 'origen', 'eliminado'], 'integer'],
            [['inicio_g', 'fin_g', 'inicio_r', 'fin_r', 'inicio_e', 'fin_e'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_planeacion_mes' => 'Id planeacion mes',
            'id_respuesta_objetivo' => 'Id respuesta objetivo',
            'inicio_g' => 'Inicio grave',
            'fin_g' => 'Fin grave',
            'inicio_r' => 'Inicio regular',
            'fin_r' => 'Fin regular',
            'inicio_e' => 'Inicio excelente',
            'fin_e' => 'Fin excelente',
            'no_aplica' => 'No aplica',
            'origen' => 'Origen',
            'eliminado' => 'Eliminado',
        ];
    }
}