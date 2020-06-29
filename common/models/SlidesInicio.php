<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "slides_inicio".
 *
 * @property integer $id
 * @property integer $tipo_slide
 * @property integer $orden
 * @property string $titulo
 * @property string $descripcion
 * @property integer $eliminado
 */
class SlidesInicio extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'slides_inicio';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'tipo_slide', 'orden', 'eliminado'], 'integer'],
            [['titulo', 'descripcion'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tipo_slide' => 'Tipo de slide',
            'orden' => 'Orden',
            'titulo' => 'Titulo',
            'descripcion' => 'Descripción',
            'eliminado' => 'Eliminado',
        ];
    }

    protected function getHash()
    {
        return md5($this->id);
    }

    public function getPath()
    {
        if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg'))){
            return Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.png'))){
                return Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg');
            }
        }
    }

    public function getUrl()
    {

        if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg'))){
            return Yii::getAlias('@backendWebroot/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/slides/'.$this->getHash().'.png'))){
                return Yii::getAlias('@backendWebroot/web/images/pagina/inicio/slides/'.$this->getHash().'.png');
            }else{
                return Yii::getAlias('@backendWebroot/web/images/pagina/inicio/slides/'.$this->getHash().'.jpg');
            }
        }
    }

    public function deleteImage()
    {
        unlink($this->getPath());
    }

    public function getPathVideo()
    {
        if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4'))){
            return Yii::getAlias('@backend/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4');
        }else{
            return Yii::getAlias('@backend/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4');
        }
    }

    public function getUrlVideo()
    {

        if(file_exists(Yii::getAlias('@backend/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4'))){
            return Yii::getAlias('@backendWebroot/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4');
        }else{
            return Yii::getAlias('@backendWebroot/web/images/pagina/inicio/videos/'.$this->getHash().'.mp4');
        }
    }

    public function deleteVideo()
    {
        unlink($this->getPathVideo());
    }

    public function getPathLogo($tipo)
    {
        if(file_exists(Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.jpg'))){
            return Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.png'))){
                return Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.png');
            }else{
                return Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.jpg');
            }
        }
    }

    public function getUrlLogo($tipo)
    {

        if(file_exists(Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.jpg'))){
            return Yii::getAlias('@backendWebroot/web/images/logos/frontend/'.$tipo.'.jpg');
        }else{
            if(file_exists(Yii::getAlias('@backend/web/images/logos/frontend/'.$tipo.'.png'))){
                return Yii::getAlias('@backendWebroot/web/images/logos/frontend/'.$tipo.'.png');
            }else{
                return Yii::getAlias('@backendWebroot/web/images/logos/frontend/'.$tipo.'.jpg');
            }
        }
    }

    public function deleteImageLogo($tipo)
    {
        unlink($this->getPathLogo($tipo));
    }
}