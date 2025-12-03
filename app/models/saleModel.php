<?php

namespace app\models;

require_once __DIR__ . '/mainModel.php';

class saleModel extends mainModel {


    
    public function listarProductosPorVenta($venta_codigo) {
    $conexion = $this->conectar();
    $sql = "SELECT p.producto_id, p.producto_nombre 
            FROM venta_detalle vd 
            JOIN producto p ON vd.producto_id = p.producto_id 
            WHERE vd.venta_codigo = :venta_codigo";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':venta_codigo', $venta_codigo);
    $stmt->execute();

    return $stmt->fetchAll(\PDO::FETCH_ASSOC); // Retorna id y nombre
}



    public function listarVentasFiltrado($tipo, $valor) {
    $conexion = $this->conectar();

    switch ($tipo) {
        case 'MONTH':
            // valor: '2025-07'
            $sql = "SELECT v.*, 
                        CONCAT(c.cliente_nombre, ' ', c.cliente_apellido) AS nombre_cliente, 
                        CONCAT(u.usuario_nombre, ' ', u.usuario_apellido) AS nombre_usuario 
                    FROM venta v 
                    JOIN cliente c ON v.cliente_id = c.cliente_id 
                    JOIN usuario u ON v.usuario_id = u.usuario_id 
                    WHERE DATE_FORMAT(v.venta_fecha, '%Y-%m') = :valor
                    ORDER BY v.venta_fecha DESC";
            break;

        case 'WEEK':
            // valor: '2025-W26'
            $year = substr($valor, 0, 4);
            $week = substr($valor, 6);
            $sql = "SELECT v.*, 
                        CONCAT(c.cliente_nombre, ' ', c.cliente_apellido) AS nombre_cliente, 
                        CONCAT(u.usuario_nombre, ' ', u.usuario_apellido) AS nombre_usuario 
                    FROM venta v 
                    JOIN cliente c ON v.cliente_id = c.cliente_id 
                    JOIN usuario u ON v.usuario_id = u.usuario_id 
                    WHERE YEAR(v.venta_fecha) = :year AND WEEK(v.venta_fecha, 1) = :week
                    ORDER BY v.venta_fecha DESC";
            break;

        case 'YEAR':
            $sql = "SELECT v.*, 
                        CONCAT(c.cliente_nombre, ' ', c.cliente_apellido) AS nombre_cliente, 
                        CONCAT(u.usuario_nombre, ' ', u.usuario_apellido) AS nombre_usuario 
                    FROM venta v 
                    JOIN cliente c ON v.cliente_id = c.cliente_id 
                    JOIN usuario u ON v.usuario_id = u.usuario_id 
                    WHERE YEAR(v.venta_fecha) = :valor
                    ORDER BY v.venta_fecha DESC";
            break;

        default:
            return [];
    }

    $stmt = $conexion->prepare($sql);

    if ($tipo === 'WEEK') {
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':week', $week);
    } else {
        $stmt->bindParam(':valor', $valor);
    }

    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
public function obtenerDatosProducto($producto_id) {
    $conexion = $this->conectar();
    $sql = "SELECT producto_nombre, producto_precio_venta, producto_precio_compra
            FROM producto 
            WHERE producto_id = :producto_id";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':producto_id', $producto_id, \PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch(\PDO::FETCH_ASSOC);
}


}