<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "iniciativas".
 *
 * @property integer $id
 * @property integer $id_respuesta_objetivo
 * @property integer $id_responsable
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property string $nombre
 * @property integer $eliminado
 */
class Iniciativas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'iniciativas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_respuesta_objetivo', 'id_responsable', 'eliminado'], 'integer'],
            [['fecha_inicio', 'fecha_fin', 'nombre'], 'string'],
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
            'id responsable' => 'Id responsable',
            'fecha inicio' => 'Fecha inicio',
            'fecha fin' => 'Fecha fin',
            'nombre' => 'Nombre',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerObjetivo(){
        return RespuestasObjetivos::findOne($this->id_respuesta_objetivo);
    }

    public function obtenerInicio(){
        $fecha_inicio = $this->fecha_inicio;
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha_inicio_sep = explode('-', $fecha_inicio);

        return ltrim($fecha_inicio_sep[2], '0').' de '.$meses[ltrim($fecha_inicio_sep[1], 0)].' de '.$fecha_inicio_sep[0];
    }

    public function obtenerFin(){
        $fecha_fin = $this->fecha_fin;
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha_fin_sep = explode('-', $fecha_fin);

        return ltrim($fecha_fin_sep[2], '0').' de '.$meses[ltrim($fecha_fin_sep[1], 0)].' de '.$fecha_fin_sep[0];
    }

    public function obtenerPeriodo(){
        $fecha_inicio = $this->fecha_inicio;
        $fecha_fin = $this->fecha_fin;
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha_inicio_sep = explode('-', $fecha_inicio);
        $fecha_fin_sep = explode('-', $fecha_fin);

        return 'Del '.ltrim($fecha_inicio_sep[2], '0').' de '.$meses[ltrim($fecha_inicio_sep[1], 0)].' de '.$fecha_inicio_sep[0].' al '.ltrim($fecha_fin_sep[2], '0').' de '.$meses[ltrim($fecha_fin_sep[1], 0)].' de '.$fecha_fin_sep[0];
    }

    public function identificarSemana(){
        /*$fecha_inicio = $this->fecha_inicio;
        $fecha_fin = $this->fecha_fin;
        $fecha_actual = date('Y-m-d');

        $fecha_inicio_seg = strtotime($fecha_inicio.' 00:00:00');
        $fecha_fin_seg = strtotime($fecha_fin.' 23:59:59');
        $fecha_actual_seg = strtotime($fecha_actual.' 23:59:59');

        if($fecha_actual_seg >= $fecha_inicio_seg && $fecha_actual_seg <= $fecha_fin_seg){
        
            $diferencia_segundos = $fecha_actual_seg - $fecha_inicio_seg;
            return ceil($diferencia_segundos / (60 * 60 * 24 * 7));
        }else{
            return 0;
        }*/
        return date('W-Y');
    }

    public function obtenerPorcentaje(){
        $total_resultados = ResultadosIniciativas::find()->where('id_iniciativa = '.$this->id.' AND eliminado = 0')->count();
        $total_realizados = ResultadosIniciativas::find()->where('id_iniciativa = '.$this->id.' AND resultado = 1 AND eliminado = 0')->count();

        if($total_resultados > 0)
            return number_format(round((($total_realizados * 100) / $total_resultados), 2), 2, '.', '');
        else
            return '0.00';
    }
}