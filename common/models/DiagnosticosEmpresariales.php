<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "diagnosticos_empresariales".
 *
 * @property integer $id
 * @property integer $id_planeacion
 * @property integer $id_cliente
 * @property integer $id_usuario
 * @property string $fecha
 * @property integer $eliminado
 */
class DiagnosticosEmpresariales extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'diagnosticos_empresariales';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_planeacion', 'id_cliente', 'id_usuario', 'eliminado'], 'integer'],
            [['fecha'], 'string'],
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
            'id_cliente' => 'ID cliente',
            'id_usuario' => 'ID usuario',
            'fecha' => 'Fecha',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerPorcentajePersonal(){
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$this->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $acumulado = 0;
        $total_secciones = 0;
        foreach ($secciones as $seccion) {
            $acumulado += $seccion->obtenerPorcentaje($this->id);
            $total_secciones++;
        }
        return round(($acumulado / $total_secciones), 2);
    }

    public function obtenerPorcentajeGlobal(){
        $secciones = SeccionesDiagnostico::find()->select(['secciones_diagnostico.*'])->innerJoin('preguntas_diagnostico', 'secciones_diagnostico.id = preguntas_diagnostico.id_seccion')->innerJoin('respuestas_diagnostico', 'preguntas_diagnostico.id = respuestas_diagnostico.id_pregunta')->where('respuestas_diagnostico.id_diagnostico = '.$this->id.' AND respuestas_diagnostico.eliminado = 0 AND preguntas_diagnostico.eliminado = 0')->groupBy(['preguntas_diagnostico.id_seccion'])->orderBy(['secciones_diagnostico.orden' => SORT_ASC])->all();
        $acumulado = 0;
        $total_secciones = 0;
        foreach ($secciones as $seccion) {
            $acumulado += $seccion->obtenerPorcentajeGlobal($this->id);
            $total_secciones++;
        }
        
        return round(($acumulado / $total_secciones), 2);
    }

    public function obtenerPromedioPregunta($id_pregunta){
      $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();

      $respuestas = RespuestasDiagnostico::find()->select(['respuestas_diagnostico.*'])
      ->innerJoin('diagnosticos_empresariales', 'respuestas_diagnostico.id_diagnostico = diagnosticos_empresariales.id')
      ->where('respuestas_diagnostico.id_pregunta = '.$id_pregunta.' and contestada = 1 and respuestas_diagnostico.eliminado = 0 and diagnosticos_empresariales.id_cliente = '.$planeacion->id_cliente)->all();
      // $diag = DiagnosticosEmpresariales::find()->where('id_cliente = '.$planeacion->id_cliente.' and eliminado = 0')->all();
      $acumulado = 0;
      $total_secciones = 0;

      foreach ($respuestas as $key => $value) {
        // $respuesta = RespuestasDiagnostico::find()->select(['respuestas_diagnostico.valor'])
        // ->innerJoin('diagnosticos_empresariales', 'respuestas_diagnostico.id_diagnostico = diagnosticos_empresariales.id')
        // ->where('respuestas_diagnostico.id_pregunta = '.$id_pregunta.' and respuestas_diagnostico.contestada = 1 and respuestas_diagnostico.eliminado = 0 and diagnosticos_empresariales.id = '.$value->id)->one();

        $acumulado += $value->valor;
        $total_secciones++;

        // if ($respuesta) {
        //   $acumulado += $respuesta->valor;
        //   $total_secciones++;
        // }
      }

      return round(($acumulado / $total_secciones), 2);
    }
}
