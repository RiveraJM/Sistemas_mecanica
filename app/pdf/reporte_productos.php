
<?php
require_once __DIR__ . '/../models/mainModel.php';
require_once __DIR__ . '/../models/productModel.php';
require_once __DIR__ . '/fpdf.php';

use app\models\productModel;

$modelo = new productModel();
$productos = $modelo->listarProductos();





class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('Reporte de Productos'), 0, 1, 'C');
        $this->Ln(3);

        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(200, 200, 200);
        $this->Cell(10, 6, 'ID', 1, 0, 'C', true);
        $this->Cell(60, 6, 'Nombre', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Categoria', 1, 0, 'C', true);
        $this->Cell(25, 6, 'Precio (S/)', 1, 0, 'C', true);
        $this->Cell(20, 6, 'Stock', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 7);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo(), 0, 0, 'C');
    }
}

// Obtener datos
$modelo = new productModel();
$productos = $modelo->listarProductos();

// Crear PDF
$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 7);

foreach ($productos as $prod) {
    $pdf->Cell(10, 5, $prod['producto_id'], 1, 0, 'C');
    $pdf->Cell(60, 5, utf8_decode($prod['producto_nombre']), 1, 0, 'L');
    $pdf->Cell(25, 5, utf8_decode($prod['categoria_nombre']), 1, 0, 'L');
    $pdf->Cell(25, 5, number_format($prod['producto_precio_venta'], 2), 1, 0, 'R');
    $pdf->Cell(20, 5, $prod['producto_stock_total'], 1, 1, 'C');
}

$pdf->Output('I', 'reporte_productos.pdf');
