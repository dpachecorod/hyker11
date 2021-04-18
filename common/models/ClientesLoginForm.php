<?php
namespace common\models;

use Yii;
use yii\base\Model;
use common\models\Clientes;

/**
 * Login form
 */
class ClientesLoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;
    private $_user;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if(!isset($user)){
                $this->addError($attribute, 'Incorrect username.'.$this->username);
            }else{

                if (!$user->validatePassword($this->password)) {
                    $this->addError($attribute, 'Incorrect password.');
                }
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser());
        }
        
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return UsuariosClientes|null
     */
    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = UsuariosClientes::findByUsername($this->username);
            if ($this->_user !== null) {
                $opSuscripcion = $this->_user->obtenerSuscripcion();
            }
            
        }
        return $this->_user;
    }
}
