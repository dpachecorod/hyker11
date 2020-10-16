<?php
Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');

$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'CLI';

Yii::setAlias('@frontendWebroot', 'http://'.$host.'/frontend/');
Yii::setAlias('backendWebroot', 'http://'.$host.'/backend/');
Yii::setAlias('frontendRoot', 'http://'.$host.'/');
Yii::setAlias('backendRoot', 'http://'.$host.'/');
