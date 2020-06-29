<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "areas_canvas".
 *
 * @property integer $id
 * @property string $titulo
 * @property string $fecha
 * @property string $contenido
 * @property integer $eliminado
 */
class Articulos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'articulos';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['titulo', 'fecha', 'contenido'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Título',
            'fecha' => 'Fecha',
            'contenido' => 'Contenido',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerFecha(){
        $fecha = $this->fecha;
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha = explode('-', $fecha);
        return ltrim($fecha[2], '0').' de '.$meses[ltrim($fecha[1], 0)].' de '.$fecha[0];
    }
}
