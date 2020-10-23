<?php

namespace common\models;
use Openpay;

class OpenPayManager{
    function __construct() {
        $this->openpay = Openpay::getInstance('mzztcnncqmpakfefjnw3', 'sk_944e0fec358a49ca9942d6aeae3ce528', 'MX');
    }

    function createCustomer($name, $email){
        
        $customerData = array(
            'name' => $name,
            'email' => $email);
        
        $errorMessage = "";
        try {
            $customer = $this->openpay->customers->add($customerData);
            return $customer;
        } catch (\Exception $e){
            $errorMessage = $e->getMessage();
        }
        return $errorMessage;
    }
    

    function createPackage($paquete){
        $planDataRequest = array(
            'amount' => $paquete->precio,
            'status_after_retry' => 'cancelled',
            'retry_times' => 2,
            'name' => $paquete->nombre,
            'repeat_unit' => 'month',
            'trial_days' => $paquete->trial_time,
            'repeat_every' => '1',
            'currency' => 'MXN');
        
        $plan = $this->openpay->plans->add($planDataRequest);
        return $plan;
    }
    function deletePackage($paquete){
        if(!isset($paquete->openpay_id)) return null;
        $plan = $this->openpay->plans->get($paquete->openpay_id);
        $plan->delete();
        return $plan;
    }

    function updatePackage($paquete){
        if(!isset($paquete->openpay_id)) return null;
        $plan = $this->openpay->plans->get($paquete->openpay_id);
        $plan->name = $paquete->nombre;
        $plan->trial_days = $paquete->trial_time;
        $plan->save();
        return $plan;
    }
    function addCard($clienteId, $titular, $tarjeta, $mExp, $yExp,$cvv){
        $cardData = array(
            'holder_name' => $titular,
            'card_number' => $tarjeta,
            'cvv2' => $cvv,
            'expiration_month' =>  $mExp,
            'expiration_year' => $yExp);
        
        $customer = $this->openpay->customers->get($clienteId);
        $errorMessage = "";
        try {
            $card = $customer->cards->add($cardData);
            return $card;
        } catch (\Exception $e){
            $errorMessage = $this->getErrorMessage($e->getErrorCode());
        }
        return $errorMessage;
    }
    function getCard(){
        $customer =  $this->openpay->customers->get('a9ualumwnrcxkl42l6mh');
        $card = $customer->cards->get('k9pn8qtsvr7k7gxoq1r5');
        return $card;
    }
    function addSubscription($customerId, $planId, $cardId){
        $subscriptionData = array(
            'plan_id' => $planId,
            'card_id' => $cardId);
        
        $customer =  $this->openpay->customers->get($customerId);
        $errorMessage = "";
        try {
            $subscription = $customer->subscriptions->add($subscriptionData);
            return $subscription;
        } catch (\Exception $e){
            $errorMessage = $this->getErrorMessage($e->getErrorCode());
        }
        return $errorMessage;
    }
    function cancelarSuscripcion($customerId,$suscripId){
        $errorMessage = "";
        try {
            $customer =  $this->openpay->customers->get($customerId);
            $subscription = $customer->subscriptions->get($suscripId);
            $subscription->delete();
        } catch (\Exception $e){
            $errorMessage = $this->getErrorMessage($e->getErrorCode());
        }
        return $errorMessage;
    }

    function getSubscription($customerId, $suscripId){
        $errorMessage = "";
        try {
            $customer = $this->openpay->customers->get($customerId);
            $subscription = $customer->subscriptions->get($suscripId);
            return $subscription;
        } catch (\Exception $e){
            $errorMessage = $this->getErrorMessage($e->getErrorCode());
        }
        return $errorMessage;
    }



    function getErrorMessage($errorCode){
        switch ($errorCode) {
            case 2005:
                return "La fecha de expiración a expirado";
            case 2009:
                return "El código de seguridad es inválido";
            case 2007:
                return "El número de tarjeta es válido únicamente en pruebas";
            case 2011:
                return "La tarjeta no es soportada";
            case 3001:
                return "La tarjeta fue declinada por el banco";
            case 3002:
                return "Tarjeta expirada";
            case 3003:
                return "Fondos insuficientes";
            case 3004:
                return "La tarjeta fue reportada por robo";
            case 3005:
                return "La tarjeta ha sido rechazada por el sistema antifraude.";
            case 3006:
                return "La operación no esta permitida para este cliente o esta transacción.";
            case 3010:
                return "El banco ha restringido la tarjeta.";
            case 3011:
                return "El banco ha solicitado que la tarjeta sea retenida. Contacte al banco.";
            case 3012:
                return "Se requiere solicitar al banco autorización para realizar este pago.";
            case 3203:
                return "Promoción no valida para este tipo de tarjetas.";

            default:
                return "Error no encontrado.";
        }
    }
}