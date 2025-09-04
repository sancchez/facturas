<?php
header('Content-Type: text/html');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Ejemplo para renderizar la factura como HTML desde PHP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $invoiceData = json_decode($input, true);
    
    if (!$invoiceData) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos de factura inválidos']);
        exit;
    }

    // Renderizar HTML de la factura
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Factura <?php echo htmlspecialchars($invoiceData['invoiceNumber']); ?></title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
            .invoice { max-width: 800px; margin: 0 auto; border: 2px solid #1e40af; }
            .header { background: linear-gradient(to right, #f0f9ff, #ffffff); padding: 20px; }
            .total-amount { font-size: 24px; font-weight: bold; color: #16a34a; }
            .services-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .services-table th, .services-table td { border: 1px solid #ccc; padding: 8px; text-align: right; }
            .services-table th { background: #1e40af; color: white; }
        </style>
    </head>
    <body>
        <div class="invoice">
            <div class="header">
                <h1>ACUEDUCTO ASOMIELRODAS</h1>
                <h2>FACTURA DE SERVICIOS PÚBLICOS</h2>
                <p>Factura: <?php echo htmlspecialchars($invoiceData['invoiceNumber']); ?></p>
                <p class="total-amount">SALDO A PAGAR: $<?php echo number_format($invoiceData['totalAmount']); ?></p>
            </div>
            
            <table class="services-table">
                <thead>
                    <tr>
                        <th>DESCRIPCIÓN</th>
                        <th>CANTIDAD</th>
                        <th>VALOR UNITARIO</th>
                        <th>SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoiceData['services'] as $service): ?>
                    <tr>
                        <td style="text-align: left;"><?php echo htmlspecialchars($service['description']); ?></td>
                        <td><?php echo $service['quantity']; ?></td>
                        <td>$<?php echo number_format($service['unitValue']); ?></td>
                        <td>$<?php echo number_format($service['subtotal']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="footer">
                <p><strong>Total: $<?php echo number_format($invoiceData['totalAmount']); ?></strong></p>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>