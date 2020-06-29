<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "planeaciones".
 *
 * @property integer $id
 * @property integer $id_cliente
 * @property integer $descripcion
 * @property string $fecha
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property integer $visibilidad_objetivos
 * @property integer $eliminado
 */
class Planeaciones extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'planeaciones';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_cliente', 'visibilidad_objetivos', 'eliminado'], 'integer'],
            [['fecha', 'fecha_inicio', 'fecha_fin', 'descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_cliente' => 'ID cliente',
            'descripcion' => 'Descripcion',
            'fecha' => 'Fecha',
            'fecha_inicio' => 'Fecha inicio',
            'fecha_fin' => 'Fecha fin',
            'visibilidad_objetivos' => 'Visibilidad objetivos',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerInicio(){
        $fecha_sep = explode('-', $this->fecha_inicio);
        return $fecha_sep[1].'-'.$fecha_sep[0];
    }

    public function obtenerFin(){
        $fecha_sep = explode('-', $this->fecha_fin);
        return $fecha_sep[1].'-'.$fecha_sep[0];
    }

    public function obtenerTotalMeses(){
        $contador_meses = 0;
        $fecha_inicio_planeacion_sep = explode('-', $this->fecha_inicio);
        $fecha_fin_planeacion_sep = explode('-', $this->fecha_fin);

        $mes_inicio = ltrim($fecha_inicio_planeacion_sep[1], '0');
        $mes_fin = ltrim($fecha_fin_planeacion_sep[1], '0');

        $ano_inicio = ltrim($fecha_inicio_planeacion_sep[0], '0');
        $ano_fin = ltrim($fecha_fin_planeacion_sep[0], '0');

        $meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

        while (!($mes_inicio == $mes_fin && $ano_inicio == $ano_fin)) {
            if($mes_inicio == 12){
                $mes_inicio = 0;
                $ano_inicio++;
            }

            $mes_inicio++;
            $contador_meses++;
        }

        if($mes_inicio == $mes_fin && $ano_inicio == $ano_fin){
            $contador_meses++;
        }

        return $contador_meses;
    }
}