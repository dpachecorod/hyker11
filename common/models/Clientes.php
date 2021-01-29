<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "clientes".
 *
 * @property integer $id
 * @property integer $id_sector
 * @property string $nombre
 * @property string $ingresos
 * @property string $trabajadores
 * @property string $fecha_registro
 * @property integer $eliminado
 */
class Clientes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'clientes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_sector', 'eliminado'], 'integer'],
            [['nombre', 'ingresos', 'trabajadores', 'fecha_registro',"id_openpay"], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_sector' => 'ID sector',
            'nombre' => 'Nombre',
            'ingresos' => 'Ingresos',
            'trabajadores' => 'Trabajadores',
            'fecha_registro' => 'Fecha de registro',
            'eliminado' => 'Eliminado',
        ];
    }

    public function getPath()
    {
        if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id.'/logo.jpg'))){
            return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id.'/logo.jpg');
        }else{
            if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id.'/logo.png'))){
                return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id.'/logo.png');
            }else{
                return Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id.'/logo.jpg');
            }
        }
    }

    public function getUrl()
    {

        if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id.'/logo.jpg'))){
            return Yii::getAlias('@web/images/clientes/'.$this->id.'/logo.jpg');
        }else{
            if(file_exists(Yii::getAlias('@web/web/images/clientes/'.$this->id.'/logo.png'))){
                return Yii::getAlias('@web/images/clientes/'.$this->id.'/logo.png');
            }else{
                return Yii::getAlias('@web/images/clientes/'.$this->id.'/logo.jpg');
            }
        }
    }

    public function createDir(){
        if (!file_exists(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id.'/'))) {
            mkdir(Yii::getAlias(Yii::$app->basePath.'/web/images/clientes/'.$this->id), 0755);
        }
    }
    

    public function deleteImage()
    {
        unlink($this->getPath());
    }

    public function obtenerFechaRegistro()
    {
        $fecha = $this->fecha_registro;
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

        $fecha = explode('-', $fecha);
        return ltrim($fecha[2], '0').' de '.$meses[ltrim($fecha[1], 0)].' de '.$fecha[0];
    }

    public function obtenerTipoEmpresa(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
        if($diagnostico){
            $sector = Sectores::findOne($this->id_sector);
            $total_ingresos = $this->ingresos;
            $total_trabajadores = $this->trabajadores;
            $total_diagnostico = $diagnostico->obtenerPorcentajeGlobal();
            if($sector->ingresos > 0){
                if($sector->trabajadores > 0){
                    $calificacion = ((($total_ingresos * 100) / $sector->ingresos) + (($total_trabajadores * 100) / $sector->trabajadores) + ($total_diagnostico)) / 3;
                }else{
                    $calificacion = ((($total_ingresos * 100) / $sector->ingresos) + ($total_diagnostico)) / 3;
                }
            }else{
                if($sector->trabajadores > 0){
                    $calificacion = ((($total_trabajadores * 100) / $sector->trabajadores) + ($total_diagnostico)) / 3;
                }else{
                    $calificacion = ($total_diagnostico) / 3;
                }
            }
            $calificacion = ((($total_ingresos * 100) / $sector->ingresos) + (($total_trabajadores * 100) / $sector->trabajadores) + ($total_diagnostico)) / 3;

            if($total_diagnostico >= 0){
                if($calificacion >= $sector->mi_min && $calificacion < $sector->mi_max){
                    return 'Micro empresa';
                }else{
                    if($calificacion >= $sector->pe_min && $calificacion < $sector->pe_max){
                        return 'Pequeña empresa';
                    }else{
                        return 'Mediana empresa';
                    }
                }
            }else{
                return '1';
            }
        }else{
            return '2';
        }
    }

    public function obtenerIdTipoEmpresa(){
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $diagnostico = DiagnosticosEmpresariales::find()->where('id_planeacion = '.$planeacion->id.' AND id_cliente = '.\Yii::$app->user->getIdentity()->id_cliente.' AND eliminado = 0')->one();
        if($diagnostico){
            $sector = Sectores::findOne($this->id_sector);
            $total_ingresos = $this->ingresos;
            $total_trabajadores = $this->trabajadores;
            $total_diagnostico = $diagnostico->obtenerPorcentajeGlobal();
            $calificacion = ((($total_ingresos * 100) / $sector->ingresos) + (($total_trabajadores * 100) / $sector->trabajadores) + ($total_diagnostico)) / 3;
            
            if($total_diagnostico > 0){
                if($calificacion >= $sector->mi_min && $calificacion < $sector->mi_max){
                    return '1';
                }else{
                    if($calificacion >= $sector->pe_min && $calificacion < $sector->pe_max){
                        return '2';
                    }else{
                        return '3';
                    }
                }
            }else{
                return '0';
            }
        }else{
            return '0';
        }
    }

    public function obtenerFechasPlaneacion(){
        $meses = array('','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
        $planeacion = \Yii::$app->user->getIdentity()->obtenerPlaneacion();
        $fecha_sep_inicio = explode('-', $planeacion->fecha_inicio);
        $fecha_sep_fin = explode('-', $planeacion->fecha_fin);

        return 'Planeación de '.$meses[ltrim($fecha_sep_inicio[1], 0)].'-'.$fecha_sep_inicio[0].' al '.$meses[ltrim($fecha_sep_fin[1], 0)].'-'.$fecha_sep_fin[0];
    }
}
