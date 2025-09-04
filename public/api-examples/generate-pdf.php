<?php
header('Content-Type: application/pdf');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'vendor/autoload.php'; // Para usar librerías como TCPDF o Dompdf

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $invoiceData = json_decode($input, true);
    
    if (!$invoiceData) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos de factura inválidos']);
        exit;
    }

    try {
        // Usando TCPDF (instalar con composer install tecnickcom/tcpdf)
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('Acueducto Asomielrodas');
        $pdf->SetAuthor('Sistema de Facturación');
        $pdf->SetTitle('Factura de Servicios Públicos');
        
        $pdf->AddPage();
        
        // Generar contenido HTML para el PDF
        $html = generateInvoiceHTML($invoiceData);
        $pdf->writeHTML($html, true, false, true, false, '');
        
        $pdf->Output('factura_' . $invoiceData['invoiceNumber'] . '.pdf', 'D');
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al generar PDF: ' . $e->getMessage()]);
    }
}

function generateInvoiceHTML($data) {
    // Función para convertir los datos en HTML para PDF
    $html = '
    <style>
        body { font-family: helvetica; font-size: 10px; }
        .header { border: 2px solid #1e40af; background: #f0f9ff; padding: 15px; }
        .total { font-size: 18px; font-weight: bold; color: #16a34a; }
        table { border-collapse: collapse; width: 100%; }
        td, th { border: 1px solid #666; padding: 5px; }
        .center { text-align: center; }
        .right { text-align: right; }
    </style>
    <div class="header">
        <h1>ACUEDUCTO ASOMIELRODAS</h1>
        <p>Factura: ' . $data['invoiceNumber'] . '</p>
        <p class="total">Total: $' . number_format($data['totalAmount']) . '</p>
    </div>
    <!-- Agregar más HTML según la estructura necesaria -->
    ';
    
    return $html;
}
?>