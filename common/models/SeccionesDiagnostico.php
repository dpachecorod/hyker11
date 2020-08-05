<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "secciones_diagnostico".
 *
 * @property integer $id
 * @property integer $orden
 * @property integer $nombre
 * @property integer $descripcion
 * @property integer $eliminado
 */
class SeccionesDiagnostico extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'secciones_diagnostico';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['id_diagnostico']);
    }


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'orden', 'eliminado'], 'integer'],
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
            'orden' => 'Orden',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerTotalPreguntas(){
        return PreguntasDiagnostico::find()->where('id_seccion = '.$this->id.' AND eliminado = 0')->count();
    }

    public function obtenerPorcentaje($id_diagnostico){
        $respuestas = RespuestasDiagnostico::find()->select(['respuestas_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$id_diagnostico.' AND preguntas_diagnostico.id_seccion = '.$this->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->all();
        $total_preguntas = 0;
        $valor_acumulado = 0;
        foreach ($respuestas as $respuesta) {
            $total_preguntas++;
            $valor_acumulado += $respuesta->valor;
        }
        return round(($valor_acumulado / $total_preguntas), 2);
    }

    public function obtenerPorcentajeGlobal(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

        $respuestas = RespuestasDiagnostico::find()->select(['respuestas_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.$planeacion->id.' AND preguntas_diagnostico.id_seccion = '.$this->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->all();
        
        $total_preguntas = 0;
        $valor_acumulado = 0;
        foreach ($respuestas as $respuesta) {
            $total_preguntas++;
            $valor_acumulado += $respuesta->valor;
        }

        return round(($valor_acumulado / $total_preguntas), 2);
    }
}
