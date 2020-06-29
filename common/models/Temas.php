<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "temas".
 *
 * @property integer $id
 * @property string $nombre
 * @property previa $nombre
 * @property contenido $nombre
 * @property fecha $nombre
 * @property integer $eliminado
 */
class Temas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'temas';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'eliminado'], 'integer'],
            [['nombre', 'previa', 'contenido', 'fecha'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'previa' => 'Previa',
            'contenido' => 'Contenido',
            'fecha' => 'Fecha',
            'eliminado' => 'Eliminado',
        ];
    }

    public function obtenerNombreResumido($cantidad)
    {
        if(strlen($this->nombre) < $cantidad){
            return $this->nombre;
        }else{
            return substr($this->nombre, 0, $cantidad).'...';            
        }
    }

    public function obtenerPreviaResumida($cantidad)
    {
        if(strlen($this->previa) < $cantidad){
            return $this->previa;
        }else{
            return substr($this->previa, 0, $cantidad).'...';            
        }
    }

    public function obtenerDia()
    {
        $fecha_hora_sep = explode(' ', $this->fecha);
        $fecha_sep = explode('-', $fecha_hora_sep[0]);
        $hora_sep = explode(':', $fecha_hora_sep[1]);
        $dia = $fecha_sep[2];
        return ltrim($dia, '0');
    }

    public function obtenerMes()
    {
        $meses = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
        $fecha_hora_sep = explode(' ', $this->fecha);
        $fecha_sep = explode('-', $fecha_hora_sep[0]);
        $hora_sep = explode(':', $fecha_hora_sep[1]);
        $mes = $fecha_sep[1];
        return substr($meses[ltrim($mes, '0')], 0, 3).'.';
    }

    protected function getHash()
    {
        return md5($this->id);
    }

    public function getPath()
    {
        if(file_exists(Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg'))){
            return Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.png'))){
                return Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg');
            }
        }
    }

    public function getUrl()
    {

        if(file_exists(Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg'))){
            return Yii::getAlias('@backendWebroot/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/pagina/aprende/previa/'.$this->getHash().'.png'))){
                return Yii::getAlias('@backendWebroot/web/images/pagina/aprende/previa/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias('@backendWebroot/web/images/pagina/aprende/previa/'.$this->getHash().'.jpg');
            }
        }
    }

    public function deleteImage()
    {
        unlink($this->getPath());
    }
}