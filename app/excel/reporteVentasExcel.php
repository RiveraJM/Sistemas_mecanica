<?php
// 👇 Muy importante: desactiva salida automática de errores o espacios
ob_start();

require '../../vendor/autoload.php';
require_once '../models/saleModel.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use app\models\saleModel;

// Crear instancia del modelo
$modelo = new saleModel();
$ventas = $modelo->listarVentasFiltrado('MONTH', date('Y-m')); // o el valor dinámico de $_GET

// Crear hoja de cálculo
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Encabezados
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Fecha');
$sheet->setCellValue('C1', 'Cliente');
$sheet->setCellValue('D1', 'Cajero');
$sheet->setCellValue('E1', 'Total');
$sheet->setCellValue('F1', 'Pagado');
$sheet->setCellValue('G1', 'Cambio');
$sheet->setCellValue('H1', 'Productos');

// Agregar datos
$fila = 2;
$totalVentas = 0;

foreach ($ventas as $venta) {
    $productos = $modelo->listarProductosPorVenta($venta['venta_codigo']);
    $nombres_productos = implode(", ", $productos);
    $totalVentas += $venta['venta_total'];

    $sheet->setCellValue("A$fila", $venta['venta_id']);
    $sheet->setCellValue("B$fila", $venta['venta_fecha']);
    $sheet->setCellValue("C$fila", $venta['nombre_cliente']);
    $sheet->setCellValue("D$fila", $venta['nombre_usuario']);
    $sheet->setCellValue("E$fila", $venta['venta_total']);
    $sheet->setCellValue("F$fila", $venta['venta_pagado']);
    $sheet->setCellValue("G$fila", $venta['venta_cambio']);
    $sheet->setCellValue("H$fila", $nombres_productos);

    $fila++;
}

// Insertar total al final
$sheet->setCellValue("D$fila", 'TOTAL:');
$sheet->setCellValue("E$fila", $totalVentas);

// Estilos opcionales (negrita para encabezado y total)
$sheet->getStyle("A1:H1")->getFont()->setBold(true);
$sheet->getStyle("D$fila:E$fila")->getFont()->setBold(true);

// 👇 LIMPIAR cualquier salida antes de enviar headers
if (ob_get_length()) ob_end_clean();

// Descarga el archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="reporte_ventas.xlsx"');
header('Cache-Control: max-age=0');

// Crear escritor y enviar al navegador
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
