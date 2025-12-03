<?php

namespace app\controllers;
use app\models\mainModel;

class loginController extends mainModel{

    /*----------  Controlador iniciar sesion  ----------*/
    public function iniciarSesionControlador(){

        $usuario = $this->limpiarCadena($_POST['login_usuario']);
        $clave = $this->limpiarCadena($_POST['login_clave']);

        # Verificando campos obligatorios #
        if($usuario == "" || $clave == ""){
            echo '<article class="message is-danger">
              <div class="message-body">
                <strong>Ocurrió un error inesperado</strong><br>
                No has llenado todos los campos que son obligatorios
              </div>
            </article>';
            return;
        }

        # Verificando integridad de los datos #
        if($this->verificarDatos("[a-zA-Z0-9]{4,20}", $usuario)){
            echo '<article class="message is-danger">
              <div class="message-body">
                <strong>Ocurrió un error inesperado</strong><br>
                El USUARIO no coincide con el formato solicitado
              </div>
            </article>';
            return;
        }

        if($this->verificarDatos("[a-zA-Z0-9$@.-]{7,100}", $clave)){
            echo '<article class="message is-danger">
              <div class="message-body">
                <strong>Ocurrió un error inesperado</strong><br>
                La CLAVE no coincide con el formato solicitado
              </div>
            </article>';
            return;
        }

        

        # Verificando usuario #
        $check_usuario = $this->ejecutarConsulta("SELECT * FROM usuario WHERE usuario_usuario='$usuario'");

        if($check_usuario->rowCount() == 1){
            $check_usuario = $check_usuario->fetch();

            if($check_usuario['usuario_usuario'] == $usuario && password_verify($clave, $check_usuario['usuario_clave'])){

                $_SESSION['id'] = $check_usuario['usuario_id'];
                $_SESSION['nombre'] = $check_usuario['usuario_nombre'];
                $_SESSION['apellido'] = $check_usuario['usuario_apellido'];
                $_SESSION['usuario'] = $check_usuario['usuario_usuario'];
                $_SESSION['foto'] = $check_usuario['usuario_foto'];
                $_SESSION['caja'] = $check_usuario['caja_id'];


                # Datos de sesión
$_SESSION['id'] = $check_usuario['usuario_id'];
$_SESSION['nombre'] = $check_usuario['usuario_nombre'];
$_SESSION['apellido'] = $check_usuario['usuario_apellido'];
$_SESSION['usuario'] = $check_usuario['usuario_usuario'];
$_SESSION['foto'] = $check_usuario['usuario_foto'];
$_SESSION['caja'] = $check_usuario['caja_id'];

/*===== Obtener rol principal =====*/
$usuario_id = $_SESSION['id'];
$rolQuery = $this->ejecutarConsulta("
    SELECT r.nombre FROM roles r
    JOIN usuario_roles ur ON r.roles_id = ur.roles_id
    WHERE ur.user_id = '$usuario_id'
    LIMIT 1
");

if ($rolQuery && $rolQuery->rowCount() > 0) {
    $rolData = $rolQuery->fetch();
    $_SESSION['rol'] = $rolData['nombre']; // ejemplo: "Vendedor"
} else {
    $_SESSION['rol'] = "Sin Rol";
}

                /*===== Cargar roles del usuario =====*/
                require_once __DIR__ . '/../models/mainModel.php';
                $conexion = mainModel::conectar();

                $query_roles = $conexion->prepare("
                    SELECT r.nombre FROM roles r
                    INNER JOIN usuario_roles ur ON r.roles_id = ur.roles_id
                    WHERE ur.user_id = :user_id
                ");
                $query_roles->bindParam(':user_id', $_SESSION['id'], \PDO::PARAM_INT);
                $query_roles->execute();

               $roles = $query_roles->fetchAll(\PDO::FETCH_COLUMN);
$_SESSION['roles'] = $roles;
$_SESSION['rol'] = $roles[0] ?? 'Invitado'; // <<--- IMPORTANTE



                if(headers_sent()){
                    echo "<script> window.location.href='".APP_URL."dashboard/'; </script>";
                } else {
                    header("Location: ".APP_URL."dashboard/");
                }

            } else {
                echo '<article class="message is-danger">
                  <div class="message-body">
                    <strong>Ocurrió un error inesperado</strong><br>
                    Usuario o clave incorrectos
                  </div>
                </article>';
            }

        } else {
            echo '<article class="message is-danger">
              <div class="message-body">
                <strong>Ocurrió un error inesperado</strong><br>
                Usuario o clave incorrectos
              </div>
            </article>';
        }
    }

    /*----------  Controlador cerrar sesion  ----------*/
    public function cerrarSesionControlador(){
        session_destroy();

        if(headers_sent()){
            echo "<script> window.location.href='".APP_URL."login/'; </script>";
        } else {
            header("Location: ".APP_URL."login/");
        }
    }

}
