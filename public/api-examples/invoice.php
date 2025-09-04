<?php
require_once '../config/database.php';
require_once '../config/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// API funcional para obtener datos de factura desde la base de datos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $codigo = $_GET['codigo'] ?? null;
    
    if (!$codigo) {
        http_response_code(400);
        echo json_encode(['error' => 'Código de factura requerido']);
        exit;
    }

    try {
        $db = new DatabaseConfig();
        $pdo = $db->getConnection();
        
        // Obtener datos completos de la factura usando la vista
        $stmt = $pdo->prepare('SELECT * FROM view_facturas WHERE codigo = ?');
        $stmt->execute([$codigo]);
        $facturaData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$facturaData) {
            http_response_code(404);
            echo json_encode(['error' => 'Factura no encontrada']);
            exit;
        }
        
        // Obtener detalles de la factura
        $stmt = $pdo->prepare('
            SELECT fd.*, s.nombre as servicio_nombre 
            FROM factura_detalles fd 
            JOIN facturas f ON fd.factura_id = f.id 
            JOIN servicios s ON fd.servicio_id = s.id 
            WHERE f.codigo = ?
        ');
        $stmt->execute([$codigo]);
        $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener consumos históricos del cliente
        $stmt = $pdo->prepare('
            SELECT año, mes, consumo, lectura, fecha_lectura 
            FROM consumos_historicos 
            WHERE cliente_id = ? 
            ORDER BY año DESC, mes DESC 
            LIMIT 12
        ');
        $stmt->execute([$facturaData['cliente_id']]);
        $consumosHistoricos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Formatear consumos históricos para el gráfico
        $consumptionChart = [];
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        
        foreach ($consumosHistoricos as $consumo) {
            $consumptionChart[] = [
                'month' => $meses[$consumo['mes'] - 1],
                'consumption' => (int)$consumo['consumo'],
                'reading' => (int)$consumo['lectura'],
                'isEstimated' => false
            ];
        }
        
        // Formatear servicios para la tabla
        $services = [];
        foreach ($detalles as $detalle) {
            $services[] = [
                'description' => $detalle['descripcion'],
                'quantity' => (int)$detalle['cantidad'],
                'unitValue' => (float)$detalle['valor_unitario'],
                'unitCost' => (float)$detalle['valor_unitario'],
                'meters' => $detalle['metros_consumidos'] > 0 ? 'M3' : '',
                'subsidy' => (float)$detalle['subsidio'],
                'subtotal' => (float)$detalle['total'],
                'balance' => (float)$detalle['total']
            ];
        }
        
        // Construir respuesta con datos reales de la base de datos
        $invoice = [
            'invoiceNumber' => $facturaData['numero_factura'],
            'month' => strtoupper(date('F', strtotime($facturaData['periodo']))),
            'year' => date('Y', strtotime($facturaData['periodo'])),
            'issueDate' => date('d-M-Y', strtotime($facturaData['fecha_emision'])),
            'dueDate' => date('d-M-Y', strtotime($facturaData['fecha_vencimiento'])),
            'totalAmount' => (float)$facturaData['total'],
            'customer' => [
                'name' => $facturaData['cliente_nombre'],
                'address' => $facturaData['cliente_direccion'],
                'neighborhood' => $facturaData['cliente_barrio'] ?? 'RURAL',
                'city' => $facturaData['empresa_ciudad'] . ' - ' . $facturaData['empresa_departamento'],
                'accountNumber' => $facturaData['cliente_numero_cuenta'],
                'meterNumber' => $facturaData['cliente_numero_medidor'],
                'userType' => $facturaData['cliente_tipo_usuario'],
                'stratum' => 'ESTRATO ' . $facturaData['cliente_estrato'],
                'referenceCode' => $facturaData['codigo'],
                'subscriberCode' => $facturaData['cliente_numero_cuenta'] . '-' . $facturaData['codigo']
            ],
            'consumption' => $consumptionChart,
            'services' => $services,
            'currentReading' => (int)$facturaData['lectura_actual'],
            'previousReading' => (int)$facturaData['lectura_anterior'],
            'consumedM3' => (int)$facturaData['consumo_total']
        ];
        
        echo json_encode($invoice);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error del servidor: ' . $e->getMessage()]);
    }
}
?>