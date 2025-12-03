<?php
require_once __DIR__ . '/../models/mainModel.php';
require_once __DIR__ . '/../models/saleModel.php';
require_once __DIR__ . '/fpdf.php';

use app\models\saleModel;

class PDF extends FPDF {
    function Header() {
        // Encabezado principal
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(33, 47, 60);
        $this->Cell(0, 8, utf8_decode('Reporte de Ventas'), 0, 1, 'C');
        $this->Ln(5);

        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, utf8_decode('Fecha de generación: ') . date('d/m/Y H:i:s'), 0, 1, 'C');
        $this->Ln(6);

        // Cabecera de tabla
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(41, 128, 185);
        $this->SetTextColor(255, 255, 255);

        $this->Cell(10, 6, 'ID', 1, 0, 'C', true);
        $this->Cell(22, 6, 'Fecha', 1, 0, 'C', true);
        $this->Cell(30, 6, 'Cliente', 1, 0, 'C', true);
        $this->Cell(28, 6, 'Cajero', 1, 0, 'C', true);
        $this->Cell(22, 6, 'Precio Venta', 1, 0, 'C', true);
        $this->Cell(22, 6, 'Pagado', 1, 0, 'C', true);
        $this->Cell(20, 6, 'Cambio', 1, 0, 'C', true);
        $this->Cell(32, 6, 'Producto', 1, 0, 'C', true);
        $this->Cell(22, 6, 'Ganancia', 1, 0, 'C', true);
        $this->Cell(22, 6, 'Mano de obra', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',7);
        $this->Cell(0,10, utf8_decode('Página ').$this->PageNo(), 0, 0, 'C');
    }
}

// Obtener datos
$modelo = new saleModel();
$filtro = $_GET['tipo_filtro'] ?? '';
$valor = $_GET['valor'] ?? '';

if ($filtro && $valor) {
    switch ($filtro) {
        case 'mes':
            $valor = date('Y-m', strtotime($valor));
            $ventas = $modelo->listarVentasFiltrado("MONTH", $valor);
            break;
        case 'semana':
            $fecha = new DateTime($valor);
            $anio = $fecha->format("Y");
            $semana = $fecha->format("W");
            $ventas = $modelo->listarVentasFiltrado("WEEK", "$anio-W$semana");
            break;
        case 'anio':
            $ventas = $modelo->listarVentasFiltrado("YEAR", $valor);
            break;
        default:
            $ventas = $modelo->listarVentas();
    }
} else {
    $ventas = $modelo->listarVentas();
}

// Crear PDF
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(33, 47, 60);

// Inicializar totales
$total_general = 0;
$total_pagado = 0;
$total_cambio = 0;
$total_ganancia = 0;
$total_mano_obra = 0;

// Anchos de columna
$w = [10, 22, 30, 28, 22, 22, 20, 32, 22, 22]; // Agrega un ancho para mano de obra
$altura = 6;

foreach ($ventas as $venta) {
    $productos = $modelo->listarProductosPorVenta($venta['venta_codigo']);

    $nombres_productos = [];
    $ganancia_venta = 0;

    foreach ($productos as $prod) {
        $nombres_productos[] = $prod['producto_nombre'];
        $infoProducto = $modelo->obtenerDatosProducto($prod['producto_id']);
        if ($infoProducto) {
            $precio_venta = (float)$infoProducto['producto_precio_venta'];
            $precio_compra = (float)$infoProducto['producto_precio_compra'];
            $ganancia_venta += ($precio_venta - $precio_compra);
        }
    }

    // Sumar mano de obra a la ganancia
    $mano_obra = (float)$venta['mano_obra'];
    $ganancia_venta += $mano_obra;

    // Sumar totales
    $total_general += $venta['venta_total'];
    $total_pagado += $venta['venta_pagado'];
    $total_cambio += $venta['venta_cambio'];
    $total_ganancia += $ganancia_venta;
    $total_mano_obra += $mano_obra;

    // Definir la variable antes de usarla
    $nombres_productos_str = utf8_decode(implode(', ', $nombres_productos));

    // Guardar la posición Y antes de imprimir la fila
    $y = $pdf->GetY();

    // Imprimir las primeras columnas normalmente
    $pdf->Cell($w[0], $altura, $venta['venta_id'], 1, 0, 'C');
    $pdf->Cell($w[1], $altura, $venta['venta_fecha'], 1, 0, 'C');
    $pdf->Cell($w[2], $altura, utf8_decode($venta['nombre_cliente']), 1, 0, 'L');
    $pdf->Cell($w[3], $altura, utf8_decode($venta['nombre_usuario']), 1, 0, 'L');
    $pdf->Cell($w[4], $altura, number_format($venta['venta_total'], 2), 1, 0, 'R');
    $pdf->Cell($w[5], $altura, number_format($venta['venta_pagado'], 2), 1, 0, 'R');
    $pdf->Cell($w[6], $altura, number_format($venta['venta_cambio'], 2), 1, 0, 'R');

    // Imprimir MultiCell para productos
    $x = $pdf->GetX();
    $pdf->MultiCell($w[7], $altura, $nombres_productos_str, 1, 'L');

    // Ajustar la posición para la última columna
    $pdf->SetXY($x + $w[7], $y);

    $pdf->Cell($w[8], $altura, number_format($ganancia_venta, 2), 1, 0, 'R');
    $pdf->Cell($w[9], $altura, number_format($mano_obra, 2), 1, 1, 'R');
}

// Calcular 10% de ganancia
$ganancia_10 = $total_ganancia * 0.10;

// Línea de totales
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(236, 240, 241);
$pdf->SetTextColor(0, 0, 0);

$pdf->Cell($w[0] + $w[1] + $w[2] + $w[3], 7, 'TOTAL GENERAL', 1, 0, 'R', true);
$pdf->Cell($w[4], 7, number_format($total_general, 2), 1, 0, 'R', true);
$pdf->Cell($w[5], 7, number_format($total_pagado, 2), 1, 0, 'R', true);
$pdf->Cell($w[6], 7, number_format($total_cambio, 2), 1, 0, 'R', true);
$pdf->Cell($w[7], 7, '', 1, 0, 'C', true); // Productos no suma
$pdf->Cell($w[8], 7, number_format($total_ganancia, 2), 1, 0, 'R', true);
$pdf->Cell($w[9], 7, number_format($total_mano_obra, 2), 1, 1, 'R', true);

// Fila adicional: 10% de ganancia
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(253, 254, 254);
$pdf->Cell(array_sum($w) - $w[8], 7, 'Diezmo', 1, 0, 'R', true);
$pdf->Cell($w[8], 7, number_format($ganancia_10, 2), 1, 1, 'R', true);

// Salida PDF
$pdf->Output('I', 'reporte_ventas.pdf');
