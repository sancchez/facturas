<?php
require_once '../config/database.php';
require_once '../config/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// API para generar nuevas facturas dinámicamente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $clienteId = $data['cliente_id'] ?? null;
    $empresaId = $data['empresa_id'] ?? 1; // Por defecto empresa 1
    $periodo = $data['periodo'] ?? date('Y-m-01'); // Primer día del mes actual
    $lecturaActual = $data['lectura_actual'] ?? null;
    
    if (!$clienteId || !$lecturaActual) {
        http_response_code(400);
        echo json_encode(['error' => 'cliente_id y lectura_actual son requeridos']);
        exit;
    }
    
    try {
        $db = new DatabaseConfig();
        $pdo = $db->getConnection();
        
        // Verificar que el cliente existe
        $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
        $stmt->execute([$clienteId]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$cliente) {
            http_response_code(404);
            echo json_encode(['error' => 'Cliente no encontrado']);
            exit;
        }
        
        // Obtener la última lectura del cliente
        $stmt = $pdo->prepare('
            SELECT lectura, fecha_lectura 
            FROM consumos_historicos 
            WHERE cliente_id = ? 
            ORDER BY año DESC, mes DESC 
            LIMIT 1
        ');
        $stmt->execute([$clienteId]);
        $ultimaLectura = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $lecturaAnterior = $ultimaLectura ? $ultimaLectura['lectura'] : 0;
        $consumoTotal = max(0, $lecturaActual - $lecturaAnterior);
        
        // Generar código único para la factura
        $codigo = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        
        // Verificar que el código no exista
        $stmt = $pdo->prepare('SELECT id FROM facturas WHERE codigo = ?');
        $stmt->execute([$codigo]);
        while ($stmt->fetch()) {
            $codigo = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $stmt->execute([$codigo]);
        }
        
        // Generar número de factura único
        $numeroFactura = date('ymd') . rand(100, 999) . strtoupper(substr($cliente['nombre'], 0, 1));
        
        // Calcular fechas
        $fechaEmision = date('Y-m-d');
        $fechaVencimiento = date('Y-m-d', strtotime('+20 days'));
        
        // Iniciar transacción
        $pdo->beginTransaction();
        
        // Insertar factura
        $stmt = $pdo->prepare('
            INSERT INTO facturas (
                codigo, numero_factura, cliente_id, empresa_id, periodo,
                fecha_emision, fecha_vencimiento, lectura_anterior, lectura_actual,
                consumo_total, total, estado
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        
        // Calcular total básico (se actualizará después con los detalles)
        $totalBasico = $consumoTotal * 3500; // Tarifa base por m3
        
        $stmt->execute([
            $codigo, $numeroFactura, $clienteId, $empresaId, $periodo,
            $fechaEmision, $fechaVencimiento, $lecturaAnterior, $lecturaActual,
            $consumoTotal, $totalBasico, 'Pendiente'
        ]);
        
        $facturaId = $pdo->lastInsertId();
        
        // Obtener servicios disponibles
        $stmt = $pdo->prepare('SELECT * FROM servicios ORDER BY id');
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalFactura = 0;
        
        // Generar detalles de factura automáticamente
        foreach ($servicios as $servicio) {
            $cantidad = 0;
            $valorUnitario = $servicio['tarifa_base'];
            $subsidio = 0;
            
            switch ($servicio['tipo']) {
                case 'cargo_fijo':
                    $cantidad = 1;
                    // Aplicar subsidio según estrato
                    if ($cliente['estrato'] <= 3) {
                        $subsidio = $valorUnitario * 0.3; // 30% de subsidio
                    }
                    break;
                    
                case 'consumo_variable':
                    $cantidad = $consumoTotal;
                    // Subsidio para consumo básico (primeros 20 m3)
                    if ($cliente['estrato'] <= 3 && $consumoTotal > 0) {
                        $consumoBasico = min($consumoTotal, 20);
                        $subsidio = $consumoBasico * $valorUnitario * 0.5; // 50% subsidio consumo básico
                    }
                    break;
                    
                default:
                    $cantidad = $consumoTotal > 0 ? $consumoTotal : 1;
                    break;
            }
            
            if ($cantidad > 0) {
                $subtotal = ($cantidad * $valorUnitario) - $subsidio;
                $totalFactura += $subtotal;
                
                // Insertar detalle
                $stmt = $pdo->prepare('
                    INSERT INTO factura_detalles (
                        factura_id, servicio_id, descripcion, cantidad,
                        valor_unitario, metros_consumidos, lectura_anterior,
                        lectura_actual, subsidio, total
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                
                $stmt->execute([
                    $facturaId, $servicio['id'], $servicio['nombre'], $cantidad,
                    $valorUnitario, $consumoTotal, $lecturaAnterior,
                    $lecturaActual, $subsidio, $subtotal
                ]);
            }
        }
        
        // Actualizar total de la factura
        $stmt = $pdo->prepare('UPDATE facturas SET total = ? WHERE id = ?');
        $stmt->execute([$totalFactura, $facturaId]);
        
        // Registrar consumo histórico
        $stmt = $pdo->prepare('
            INSERT INTO consumos_historicos (
                cliente_id, año, mes, consumo, lectura, fecha_lectura
            ) VALUES (?, ?, ?, ?, ?, ?)
        ');
        
        $año = date('Y', strtotime($periodo));
        $mes = date('n', strtotime($periodo));
        
        $stmt->execute([
            $clienteId, $año, $mes, $consumoTotal, $lecturaActual, $fechaEmision
        ]);
        
        // Confirmar transacción
        $pdo->commit();
        
        // Retornar datos de la factura generada
        echo json_encode([
            'success' => true,
            'message' => 'Factura generada exitosamente',
            'factura' => [
                'id' => $facturaId,
                'codigo' => $codigo,
                'numero_factura' => $numeroFactura,
                'cliente_nombre' => $cliente['nombre'],
                'consumo_total' => $consumoTotal,
                'total' => $totalFactura,
                'fecha_emision' => $fechaEmision,
                'fecha_vencimiento' => $fechaVencimiento
            ]
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['error' => 'Error al generar factura: ' . $e->getMessage()]);
    }
}

// Endpoint GET para obtener lista de clientes disponibles
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $db = new DatabaseConfig();
        $pdo = $db->getConnection();
        
        $stmt = $pdo->prepare('
            SELECT id, nombre, tipo_usuario, estrato, numero_cuenta 
            FROM clientes 
            ORDER BY nombre
        ');
        $stmt->execute();
        $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'clientes' => $clientes
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al obtener clientes: ' . $e->getMessage()]);
    }
}
?>