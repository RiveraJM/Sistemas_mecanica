<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../models/userModel.php";
require_once __DIR__ . "/../libs/phpmailer/emailSender.php";

use app\models\userModel;

if (isset($_POST['correo'])) {
    $correo = $_POST['correo'];
    $usuario = userModel::buscarUsuarioPorCorreo($correo);

    if ($usuario) {
        $token = bin2hex(random_bytes(32));
        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

        userModel::guardarToken($correo, $token, $expira);

        if (enviarCorreoRecuperacion($correo, $token)) {
            echo "ok";
        } else {
            echo "error_envio";
        }
    } else {
        echo "correo_no_existe";
    }

} elseif (isset($_POST['token']) && isset($_POST['nueva_clave'])) {
    $token = $_POST['token'];
    $nuevaClave = $_POST['nueva_clave'];

    $usuario = userModel::verificarToken($token);

    if ($usuario) {
        $claveHash = password_hash($nuevaClave, PASSWORD_BCRYPT);
        userModel::actualizarPassword($usuario['usuario_id'], $claveHash);
        echo "clave_actualizada";
    } else {
        echo "token_invalido";
    }

} else {
    echo "peticion_invalida";
}
