<?php
namespace app\models;

require_once __DIR__ . "/mainModel.php";

class userModel extends mainModel {

    protected static function agregar_usuario_modelo($datos) {
        $sql = (new self())->conectar()->prepare("INSERT INTO usuarios(
            usuario_nombre, usuario_apellido, usuario_email, 
            usuario_usuario, usuario_clave, usuario_foto, 
            usuario_rol, caja_id) 
        VALUES(:Nombre, :Apellido, :Email, :Usuario, :Clave, :Foto, :Rol, :Caja)");

        $sql->bindParam(":Nombre", $datos['nombre']);
        $sql->bindParam(":Apellido", $datos['apellido']);
        $sql->bindParam(":Email", $datos['email']);
        $sql->bindParam(":Usuario", $datos['usuario']);
        $sql->bindParam(":Clave", $datos['clave']);
        $sql->bindParam(":Foto", $datos['foto']);
        $sql->bindParam(":Rol", $datos['rol']);
        $sql->bindParam(":Caja", $datos['caja_id']);
        $sql->execute();
        return $sql;
    }

    protected static function eliminar_usuario_modelo($id) {
        $sql = (new self())->conectar()->prepare("DELETE FROM usuarios WHERE usuario_id = :ID");
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }

    protected static function actualizar_usuario_modelo($datos) {
        $sql = (new self())->conectar()->prepare("UPDATE usuarios SET 
            usuario_nombre = :Nombre,
            usuario_apellido = :Apellido,
            usuario_email = :Email,
            usuario_usuario = :Usuario,
            usuario_rol = :Rol,
            caja_id = :Caja
        WHERE usuario_id = :ID");

        $sql->bindParam(":Nombre", $datos['nombre']);
        $sql->bindParam(":Apellido", $datos['apellido']);
        $sql->bindParam(":Email", $datos['email']);
        $sql->bindParam(":Usuario", $datos['usuario']);
        $sql->bindParam(":Rol", $datos['rol']);
        $sql->bindParam(":Caja", $datos['caja_id']);
        $sql->bindParam(":ID", $datos['id']);
        $sql->execute();
        return $sql;
    }

    public static function buscarUsuarioPorCorreo($correo) {
        $sql = self::ejecutar_consulta_simple("SELECT * FROM usuarios WHERE usuario_email = '$correo' LIMIT 1");
        return $sql->fetch();
    }

    public static function guardarToken($correo, $token, $expira) {
        $conexion = (new self())->conectar();
        $sql = $conexion->prepare("UPDATE usuarios SET reset_token = ?, token_expira = ? WHERE usuario_email = ?");
        $sql->execute([$token, $expira, $correo]);
        return $sql;
    }

    public static function verificarToken($token) {
        $ahora = date('Y-m-d H:i:s');
        $sql = self::ejecutar_consulta_simple("SELECT * FROM usuarios WHERE reset_token = '$token' AND token_expira > '$ahora' LIMIT 1");
        return $sql->fetch();
    }

    public static function actualizarPassword($usuario_id, $nueva_clave_hash) {
        $conexion = (new self())->conectar();
        $sql = $conexion->prepare("UPDATE usuarios SET 
            usuario_clave = ?, 
            reset_token = NULL, 
            token_expira = NULL 
            WHERE usuario_id = ?");
        $sql->execute([$nueva_clave_hash, $usuario_id]);
        return $sql;
    }

    public static function obtenerUsuarios() {
        $sql = self::ejecutar_consulta_simple("SELECT * FROM usuarios ORDER BY usuario_nombre ASC");
        return $sql->fetchAll();
    }

    public static function obtenerUsuarioPorId($id) {
        $sql = self::ejecutar_consulta_simple("SELECT * FROM usuarios WHERE usuario_id = '$id'");
        return $sql->fetch();
    }
}
