<?php
/**
 * API PARA CONSULTAR DNI - RENIEC
 * Funciona con: https://dniruc.apisperu.com/
 */

header('Content-Type: application/json; charset=utf-8');

// ==========================
// CONFIGURACIÓN
// ==========================
define('API_KEY', '4a0befc0694226ee37d3adedc3bf4809bd207bb03145dd68fad8e076081adaa2'); 
define('API_URL', 'https://dniruc.apisperu.com/api/v1/dni/');

// Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Obtener DNI desde POST
$dni = $_POST['dni'] ?? '';

// Validar DNI
if (empty($dni) || !preg_match('/^[0-9]{8}$/', $dni)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'DNI inválido']);
    exit;
}

// =====================================================
// MODO DE PRUEBA (QUITA ESTO SI NO LO NECESITAS)
// =====================================================
$datosPrueba = [
    '12345678' => [
        'nombres' => 'JUAN CARLOS',
        'apellidoPaterno' => 'PEREZ',
        'apellidoMaterno' => 'GOMEZ'
    ]
];

// Si coincide con un DNI de prueba → responder
if (isset($datosPrueba[$dni])) {
    echo json_encode([
        'success' => true,
        'modo' => 'prueba',
        'data' => $datosPrueba[$dni]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =====================================================
// MODO REAL CON API
// =====================================================

try {
    $url = API_URL . $dni;

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . API_KEY,
            'Content-Type: application/json'
        ]
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception('Error en la API: código ' . $httpCode);
    }

    $data = json_decode($response, true);

    if (!$data || !isset($data['nombres'])) {
        throw new Exception('No se encontraron datos del DNI');
    }

    echo json_encode([
        'success' => true,
        'modo' => 'real',
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
