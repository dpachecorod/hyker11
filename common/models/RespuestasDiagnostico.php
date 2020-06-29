<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "respuestas_diagnostico".
 *
 * @property integer $id
 * @property integer $id_diagnostico
 * @property integer $id_pregunta
 * @property integer $contestada
 * @property integer $valor
 * @property string $comentarios
 * @property integer $eliminado
 */
class RespuestasDiagnostico extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'respuestas_diagnostico';
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), ['id_seccion']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_diagnostico', 'id_pregunta', 'contestada', 'valor', 'eliminado'], 'integer'],
            [['comentarios'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_diagnostico' => 'Id diagnostico',
            'id_pregunta' => 'Id pregunta',
            'contestada' => 'Contestada',
            'valor' => 'Valor',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerValorGlobal(){
        $respuestas = RespuestasDiagnostico::find()->select(['respuestas_diagnostico.*'])->innerJoin('diagnosticos_empresariales', 'diagnosticos_empresariales.id = respuestas_diagnostico.id_diagnostico')->where('diagnosticos_empresariales.id_planeacion = '.\Yii::$app->user->getIdentity()->obtenerPlaneacion()->id.' AND respuestas_diagnostico.id_pregunta = '.$this->id_pregunta.' AND respuestas_diagnostico.eliminado = 0 AND diagnosticos_empresariales.eliminado = 0')->all();
        $total_preguntas = 0;
        $valor_acumulado = 0;
        foreach ($respuestas as $respuesta) {
            $total_preguntas++;
            $valor_acumulado += $respuesta->valor;
        }
        return round(($valor_acumulado / $total_preguntas), 2);
    }
}