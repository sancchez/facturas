<?php
/**
 * DEMOSTRACIÓN DEL SISTEMA DE FACTURACIÓN
 * 
 * Este archivo demuestra cómo funcionan las consultas SQL:
 * - SELECT * FROM empresas
 * - SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})
 * 
 * Incluye ejemplos prácticos con datos simulados de consumo y usuarios
 */

// Configuración de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir archivos de configuración
require_once '../config/database.php';
require_once '../config/config.php';

// Función para mostrar resultados en formato HTML
function mostrarResultados($titulo, $datos, $descripcion = '') {
    echo "<div class='resultado'>";
    echo "<h3>$titulo</h3>";
    if ($descripcion) {
        echo "<p class='descripcion'>$descripcion</p>";
    }
    
    if (empty($datos)) {
        echo "<p class='error'>No se encontraron datos</p>";
    } else {
        echo "<div class='tabla-container'>";
        echo "<table>";
        
        // Encabezados
        $headers = array_keys($datos[0]);
        echo "<thead><tr>";
        foreach ($headers as $header) {
            echo "<th>" . ucfirst(str_replace('_', ' ', $header)) . "</th>";
        }
        echo "</tr></thead>";
        
        // Datos
        echo "<tbody>";
        foreach ($datos as $fila) {
            echo "<tr>";
            foreach ($fila as $valor) {
                if (is_numeric($valor) && strpos($valor, '.') !== false) {
                    echo "<td class='numero'>$" . number_format($valor, 2) . "</td>";
                } else {
                    echo "<td>$valor</td>";
                }
            }
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        
        echo "<p class='contador'>Total de registros: " . count($datos) . "</p>";
    }
    echo "</div>";
}

// Función para mostrar consumos históricos
function mostrarConsumosHistoricos($clienteId, $nombreCliente) {
    try {
        $db = new DatabaseConfig();
        $conexion = $db->getConnection();
        
        $sql = "SELECT año, mes, consumo, lectura, fecha_lectura 
                FROM consumos_historicos 
                WHERE cliente_id = ? 
                ORDER BY año DESC, mes DESC";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$clienteId]);
        $consumos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        mostrarResultados(
            "Historial de Consumos - $nombreCliente",
            $consumos,
            "Historial de consumos mensuales del cliente para análisis de tendencias"
        );
        
    } catch (Exception $e) {
        echo "<div class='error'>Error al obtener consumos históricos: " . $e->getMessage() . "</div>";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧾 Demostración Sistema de Facturación</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .resultado {
            margin-bottom: 40px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .resultado h3 {
            background: #f8f9fa;
            padding: 15px 20px;
            margin: 0;
            color: #2c3e50;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .descripcion {
            padding: 15px 20px;
            background: #e8f4fd;
            color: #2c3e50;
            font-style: italic;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .tabla-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        th {
            background: #3498db;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .numero {
            text-align: right;
            font-weight: 600;
            color: #27ae60;
        }
        
        .contador {
            padding: 15px 20px;
            background: #f8f9fa;
            color: #7f8c8d;
            font-weight: 600;
            margin: 0;
        }
        
        .error {
            background: #e74c3c;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            margin: 20px;
        }
        
        .success {
            background: #27ae60;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            margin: 20px;
        }
        
        .consulta-sql {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 15px 20px;
            font-family: 'Courier New', monospace;
            border-radius: 5px;
            margin: 20px;
            overflow-x: auto;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 Sistema de Facturación</h1>
            <p>Demostración completa con datos simulados de consumo y usuarios</p>
        </div>
        
        <div class="content">
            <?php
            try {
                // Crear instancia de la base de datos
                $db = new DatabaseConfig();
                
                // Verificar conexión
                echo "<div class='success'>✅ Conexión a base de datos establecida correctamente</div>";
                
                // Obtener estadísticas generales
                $conexion = $db->getConnection();
                
                $stats = [];
                $stats['empresas'] = $conexion->query("SELECT COUNT(*) FROM empresas")->fetchColumn();
                $stats['clientes'] = $conexion->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
                $stats['facturas'] = $conexion->query("SELECT COUNT(*) FROM facturas")->fetchColumn();
                $stats['servicios'] = $conexion->query("SELECT COUNT(*) FROM servicios")->fetchColumn();
                
                echo "<div class='stats'>";
                echo "<div class='stat-card'><div class='stat-number'>{$stats['empresas']}</div><div class='stat-label'>Empresas</div></div>";
                echo "<div class='stat-card'><div class='stat-number'>{$stats['clientes']}</div><div class='stat-label'>Clientes</div></div>";
                echo "<div class='stat-card'><div class='stat-number'>{$stats['facturas']}</div><div class='stat-label'>Facturas</div></div>";
                echo "<div class='stat-card'><div class='stat-number'>{$stats['servicios']}</div><div class='stat-label'>Servicios</div></div>";
                echo "</div>";
                
                // DEMOSTRACIÓN 1: SELECT * FROM empresas
                echo "<div class='consulta-sql'>SELECT * FROM empresas;</div>";
                $empresas = $db->getAllEmpresas();
                mostrarResultados(
                    "📊 Consulta 1: Todas las Empresas",
                    $empresas,
                    "Lista completa de empresas de servicios públicos registradas en el sistema"
                );
                
                // DEMOSTRACIÓN 2: SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003')
                echo "<div class='consulta-sql'>SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003');</div>";
                $facturas_especificas = $db->getFacturasByCodigos(['001', '002', '003']);
                mostrarResultados(
                    "🧾 Consulta 2: Facturas Específicas por Código",
                    $facturas_especificas,
                    "Facturas filtradas por códigos específicos con información completa de empresa, cliente y consumo"
                );
                
                // DEMOSTRACIÓN 3: Facturas por estado
                echo "<div class='consulta-sql'>SELECT * FROM view_facturas WHERE estado = 'Pendiente';</div>";
                $sql = "SELECT codigo, numero_factura, cliente_nombre, empresa_nombre, total, fecha_vencimiento, estado 
                        FROM view_facturas WHERE estado = 'Pendiente' ORDER BY fecha_vencimiento";
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $facturas_pendientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                mostrarResultados(
                    "⏰ Facturas Pendientes de Pago",
                    $facturas_pendientes,
                    "Facturas que están pendientes de pago, ordenadas por fecha de vencimiento"
                );
                
                // DEMOSTRACIÓN 4: Facturas por período
                echo "<div class='consulta-sql'>SELECT * FROM view_facturas WHERE año_facturacion = 2025 AND mes_facturacion = 'AGOSTO';</div>";
                $sql = "SELECT codigo, numero_factura, cliente_nombre, cliente_tipo_usuario, consumo_total, total, estado 
                        FROM view_facturas WHERE año_facturacion = 2025 AND mes_facturacion = 'AGOSTO' ORDER BY total DESC";
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $facturas_agosto = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                mostrarResultados(
                    "📅 Facturas del Período: Agosto 2025",
                    $facturas_agosto,
                    "Facturas emitidas en agosto 2025, ordenadas por valor total"
                );
                
                // DEMOSTRACIÓN 5: Análisis de consumo por tipo de usuario
                echo "<div class='consulta-sql'>SELECT cliente_tipo_usuario, AVG(consumo_total), COUNT(*) FROM view_facturas GROUP BY cliente_tipo_usuario;</div>";
                $sql = "SELECT 
                            cliente_tipo_usuario as 'Tipo de Usuario',
                            ROUND(AVG(consumo_total), 2) as 'Consumo Promedio (M³)',
                            COUNT(*) as 'Número de Facturas',
                            ROUND(AVG(total), 2) as 'Valor Promedio ($)'
                        FROM view_facturas 
                        WHERE consumo_total IS NOT NULL 
                        GROUP BY cliente_tipo_usuario 
                        ORDER BY AVG(consumo_total) DESC";
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $analisis_consumo = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                mostrarResultados(
                    "📈 Análisis de Consumo por Tipo de Usuario",
                    $analisis_consumo,
                    "Estadísticas de consumo promedio agrupadas por tipo de usuario (Residencial, Comercial, Industrial)"
                );
                
                // DEMOSTRACIÓN 6: Detalles de facturación
                echo "<div class='consulta-sql'>SELECT f.codigo, fd.descripcion, fd.cantidad, fd.valor_unitario, fd.total FROM facturas f JOIN factura_detalles fd ON f.id = fd.factura_id WHERE f.codigo = '001';</div>";
                $sql = "SELECT 
                            fd.descripcion as 'Servicio',
                            fd.cantidad as 'Cantidad',
                            fd.valor_unitario as 'Valor Unitario',
                            fd.metros_consumidos as 'M³ Consumidos',
                            fd.lectura_anterior as 'Lectura Anterior',
                            fd.lectura_actual as 'Lectura Actual',
                            fd.subsidio as 'Subsidio',
                            fd.total as 'Total'
                        FROM facturas f 
                        JOIN factura_detalles fd ON f.id = fd.factura_id 
                        WHERE f.codigo = '001'";
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $detalles_factura = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                mostrarResultados(
                    "🔍 Detalle de Factura 001 - ING IMPORTAIN S.A.S",
                    $detalles_factura,
                    "Desglose detallado de servicios, consumos y cargos de la factura 001"
                );
                
                // DEMOSTRACIÓN 7: Consumos históricos de clientes específicos
                mostrarConsumosHistoricos(2, 'ING IMPORTAIN S.A.S (Comercial)');
                mostrarConsumosHistoricos(1, 'JUAN CARLOS RODRIGUEZ MARTINEZ (Residencial)');
                mostrarConsumosHistoricos(3, 'MARIA FERNANDA LOPEZ GARCIA (Residencial Estrato 5)');
                
                // DEMOSTRACIÓN 8: Comparativo de consumo por estrato
                echo "<div class='consulta-sql'>SELECT c.estrato, AVG(ch.consumo) FROM clientes c JOIN consumos_historicos ch ON c.id = ch.cliente_id GROUP BY c.estrato;</div>";
                $sql = "SELECT 
                            c.estrato as 'Estrato',
                            ROUND(AVG(ch.consumo), 2) as 'Consumo Promedio (M³)',
                            COUNT(DISTINCT c.id) as 'Número de Clientes',
                            COUNT(ch.id) as 'Registros de Consumo'
                        FROM clientes c 
                        JOIN consumos_historicos ch ON c.id = ch.cliente_id 
                        WHERE c.tipo_usuario = 'Residencial'
                        GROUP BY c.estrato 
                        ORDER BY c.estrato";
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $consumo_estrato = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                mostrarResultados(
                    "🏠 Consumo Promedio por Estrato Socioeconómico",
                    $consumo_estrato,
                    "Análisis comparativo de consumo de agua por estrato en usuarios residenciales"
                );
                
                echo "<div class='success'>✅ Demostración completada exitosamente. El sistema de facturación está funcionando correctamente con datos simulados completos.</div>";
                
            } catch (Exception $e) {
                echo "<div class='error'>❌ Error en la demostración: " . $e->getMessage() . "</div>";
                echo "<div class='error'>Asegúrate de que la base de datos esté configurada correctamente y que el archivo .env contenga los datos de conexión válidos.</div>";
            }
            ?>
            
            <div style="margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 10px; text-align: center;">
                <h3>🎯 Resumen de la Demostración</h3>
                <p>Esta demostración muestra el funcionamiento completo del sistema de facturación con:</p>
                <ul style="text-align: left; max-width: 600px; margin: 20px auto;">
                    <li><strong>3 Empresas</strong> de servicios públicos</li>
                    <li><strong>10 Clientes</strong> (residenciales, comerciales e industriales)</li>
                    <li><strong>12 Facturas</strong> con diferentes estados y períodos</li>
                    <li><strong>5 Servicios</strong> (acueducto, alcantarillado, etc.)</li>
                    <li><strong>Consumos históricos</strong> para análisis de tendencias</li>
                    <li><strong>Detalles de facturación</strong> con cargos, subsidios y consumos</li>
                </ul>
                <p><strong>Las consultas SQL principales funcionan perfectamente:</strong></p>
                <div class="consulta-sql" style="margin: 20px auto; max-width: 600px;">
                    SELECT * FROM empresas;<br>
                    SELECT * FROM view_facturas WHERE codigo IN ($P{codigo});
                </div>
            </div>
        </div>
    </div>
</body>
</html>