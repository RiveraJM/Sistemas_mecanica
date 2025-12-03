<?php

namespace app\models;

require_once __DIR__ . '/mainModel.php';

class productModel extends mainModel {

    public function listarProductos() {
        $conexion = $this->conectar();

        $sql = "SELECT 
                    p.producto_id, 
                    p.producto_nombre, 
                    p.producto_precio_venta, 
                    p.producto_stock_total, 
                    c.categoria_nombre 
                FROM producto p
                JOIN categoria c ON p.categoria_id = c.categoria_id 
                ORDER BY p.producto_nombre ASC";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
