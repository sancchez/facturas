<?php
require_once '../config/database.php';
require_once '../config/config.php';

// Obtener el código de la factura
$codigo = $_GET['codigo'] ?? '';

if (empty($codigo)) {
    die('Código de factura no proporcionado');
}

try {
    $pdo = getConnection();
    
    // Obtener datos de la factura con información completa
    $stmt = $pdo->prepare("
        SELECT 
            f.*,
            c.nombre as cliente_nombre,
            c.direccion as cliente_direccion,
            c.telefono as cliente_telefono,
            c.email as cliente_email,
            c.tipo_usuario,
            c.estrato,
            c.numero_cuenta,
            e.nombre as empresa_nombre,
            e.nit as empresa_nit,
            e.direccion as empresa_direccion,
            e.telefono as empresa_telefono,
            e.email as empresa_email
        FROM facturas f
        JOIN clientes c ON f.cliente_id = c.id
        JOIN empresas e ON f.empresa_id = e.id
        WHERE f.codigo = ?
    ");
    $stmt->execute([$codigo]);
    $factura = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$factura) {
        die('Factura no encontrada');
    }
    
    // Obtener detalles de la factura
    $stmt = $pdo->prepare("
        SELECT 
            fd.*,
            s.nombre as servicio_nombre,
            s.unidad_medida
        FROM factura_detalles fd
        JOIN servicios s ON fd.servicio_id = s.id
        WHERE fd.factura_id = ?
        ORDER BY s.nombre
    ");
    $stmt->execute([$factura['id']]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener consumo histórico del cliente
    $stmt = $pdo->prepare("
        SELECT *
        FROM consumos_historicos
        WHERE cliente_id = ?
        ORDER BY fecha_lectura DESC
        LIMIT 6
    ");
    $stmt->execute([$factura['cliente_id']]);
    $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    die('Error al obtener la factura: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura <?php echo htmlspecialchars($factura['codigo']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .factura-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .factura-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .factura-body {
            padding: 30px;
        }
        
        .empresa-info {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3498db;
        }
        
        .empresa-info h1 {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .info-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2em;
        }
        
        .info-section p {
            margin-bottom: 8px;
            color: #555;
        }
        
        .detalles-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .detalles-table th {
            background: #3498db;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .detalles-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .detalles-table tr:hover {
            background: #f8f9fa;
        }
        
        .total-section {
            background: #e8f4fd;
            padding: 20px;
            border-radius: 8px;
            text-align: right;
            margin-bottom: 30px;
        }
        
        .total-section .total-final {
            font-size: 1.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 10px;
        }
        
        .historico-section {
            margin-top: 30px;
        }
        
        .historico-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .historico-table th {
            background: #27ae60;
            color: white;
            padding: 12px;
            text-align: center;
        }
        
        .historico-table td {
            padding: 10px 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        .status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .status.pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .status.pagada {
            background: #d4edda;
            color: #155724;
        }
        
        .status.vencida {
            background: #f8d7da;
            color: #721c24;
        }
        
        .actions {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-print {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .actions {
                display: none;
            }
            
            .factura-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
        
        .numero-factura {
            font-size: 1.2em;
            font-weight: bold;
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="factura-container">
        <div class="factura-header">
            <h1>📄 FACTURA DE SERVICIOS PÚBLICOS</h1>
            <div class="numero-factura">N° <?php echo htmlspecialchars($factura['numero_factura']); ?></div>
            <p>Código: <?php echo htmlspecialchars($factura['codigo']); ?></p>
        </div>
        
        <div class="factura-body">
            <div class="empresa-info">
                <h1><?php echo htmlspecialchars($factura['empresa_nombre']); ?></h1>
                <p><strong>NIT:</strong> <?php echo htmlspecialchars($factura['empresa_nit']); ?></p>
                <p><?php echo htmlspecialchars($factura['empresa_direccion']); ?></p>
                <p>Tel: <?php echo htmlspecialchars($factura['empresa_telefono']); ?> | Email: <?php echo htmlspecialchars($factura['empresa_email']); ?></p>
            </div>
            
            <div class="info-grid">
                <div class="info-section">
                    <h3>👤 Información del Cliente</h3>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($factura['cliente_nombre']); ?></p>
                    <p><strong>Cuenta:</strong> <?php echo htmlspecialchars($factura['numero_cuenta']); ?></p>
                    <p><strong>Dirección:</strong> <?php echo htmlspecialchars($factura['cliente_direccion']); ?></p>
                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($factura['cliente_telefono']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($factura['cliente_email']); ?></p>
                    <p><strong>Tipo:</strong> <?php echo htmlspecialchars($factura['tipo_usuario']); ?></p>
                    <p><strong>Estrato:</strong> <?php echo htmlspecialchars($factura['estrato']); ?></p>
                </div>
                
                <div class="info-section">
                    <h3>📅 Información de Facturación</h3>
                    <p><strong>Período:</strong> <?php echo htmlspecialchars($factura['periodo']); ?></p>
                    <p><strong>Fecha Emisión:</strong> <?php echo date('d/m/Y', strtotime($factura['fecha_emision'])); ?></p>
                    <p><strong>Fecha Vencimiento:</strong> <?php echo date('d/m/Y', strtotime($factura['fecha_vencimiento'])); ?></p>
                    <p><strong>Estado:</strong> 
                        <span class="status <?php echo strtolower($factura['estado']); ?>">
                            <?php echo htmlspecialchars($factura['estado']); ?>
                        </span>
                    </p>
                    <p><strong>Consumo Total:</strong> <?php echo number_format($factura['consumo_total'], 2); ?> m³</p>
                </div>
            </div>
            
            <h3>📋 Detalle de Servicios</h3>
            <table class="detalles-table">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Cantidad</th>
                        <th>Unidad</th>
                        <th>Valor Unitario</th>
                        <th>Subtotal</th>
                        <th>Subsidio</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $detalle): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($detalle['servicio_nombre']); ?></td>
                        <td><?php echo number_format($detalle['cantidad'], 2); ?></td>
                        <td><?php echo htmlspecialchars($detalle['unidad_medida']); ?></td>
                        <td>$<?php echo number_format($detalle['valor_unitario'], 2); ?></td>
                        <td>$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                        <td>$<?php echo number_format($detalle['subsidio'], 2); ?></td>
                        <td><strong>$<?php echo number_format($detalle['total'], 2); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total-section">
                <p><strong>Subtotal:</strong> $<?php echo number_format($factura['subtotal'], 2); ?></p>
                <p><strong>Total Subsidios:</strong> $<?php echo number_format($factura['subsidio'], 2); ?></p>
                <div class="total-final">
                    <strong>TOTAL A PAGAR: $<?php echo number_format($factura['total'], 2); ?></strong>
                </div>
            </div>
            
            <?php if (!empty($historico)): ?>
            <div class="historico-section">
                <h3>📊 Historial de Consumo</h3>
                <table class="historico-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Lectura Anterior</th>
                            <th>Lectura Actual</th>
                            <th>Consumo (m³)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historico as $consumo): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($consumo['fecha_lectura'])); ?></td>
                            <td><?php echo number_format($consumo['lectura_anterior'], 2); ?></td>
                            <td><?php echo number_format($consumo['lectura_actual'], 2); ?></td>
                            <td><?php echo number_format($consumo['consumo'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="actions">
            <button class="btn btn-print" onclick="window.print()">🖨️ Imprimir</button>
            <a href="generador-facturas.php" class="btn">🔙 Volver al Generador</a>
            <a href="index.php" class="btn">🏠 Inicio</a>
        </div>
    </div>
</body>
</html>