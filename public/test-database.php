<?php
/**
 * Archivo de pruebas de base de datos accesible desde el navegador
 * Acceder desde: http://localhost/test-database.php
 */

// Configurar headers para mostrar en navegador
header('Content-Type: text/html; charset=utf-8');

// Incluir archivos de configuración
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pruebas de Base de Datos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .test-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .status-icon {
            font-weight: bold;
            margin-right: 5px;
        }
        h1, h2 {
            color: #333;
        }
        .summary {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Pruebas de Configuración de Base de Datos</h1>
        <p>Verificando el funcionamiento de las consultas SQL:</p>
        <ul>
            <li><code>SELECT * FROM empresas</code></li>
            <li><code>SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})</code></li>
        </ul>

        <?php
        $testResults = [];
        $totalTests = 0;
        $passedTests = 0;

        // Función para mostrar resultado de prueba
        function showTestResult($testName, $success, $message, $details = null) {
            global $testResults, $totalTests, $passedTests;
            
            $totalTests++;
            if ($success) $passedTests++;
            
            $testResults[] = [
                'name' => $testName,
                'success' => $success,
                'message' => $message,
                'details' => $details
            ];
            
            $class = $success ? 'success' : 'error';
            $icon = $success ? '✅' : '❌';
            
            echo "<div class='test-section $class'>";
            echo "<h3><span class='status-icon'>$icon</span>$testName</h3>";
            echo "<p><strong>Resultado:</strong> $message</p>";
            
            if ($details) {
                echo "<details><summary>Ver detalles</summary><pre>" . htmlspecialchars($details) . "</pre></details>";
            }
            
            echo "</div>";
        }

        // Prueba 1: Conexión a la base de datos
        echo "<h2>1. Prueba de Conexión</h2>";
        try {
            $connection = DatabaseConfig::getConnection();
            showTestResult(
                'Conexión a Base de Datos',
                true,
                'Conexión establecida correctamente',
                'PDO conectado exitosamente'
            );
        } catch (Exception $e) {
            showTestResult(
                'Conexión a Base de Datos',
                false,
                'Error de conexión: ' . $e->getMessage(),
                'Verifica la configuración en .env o config/database.php'
            );
        }

        // Prueba 2: Validación de estructura
        echo "<h2>2. Validación de Estructura</h2>";
        try {
            DatabaseConfig::validateDatabaseStructure();
            showTestResult(
                'Estructura de Base de Datos',
                true,
                'Todas las tablas y vistas existen',
                'Tablas: empresas, facturas, clientes, servicios\nVistas: view_facturas'
            );
        } catch (Exception $e) {
            showTestResult(
                'Estructura de Base de Datos',
                false,
                'Error en estructura: ' . $e->getMessage(),
                'Ejecuta el script database/schema.sql para crear la estructura'
            );
        }

        // Prueba 3: Consulta de empresas
        echo "<h2>3. Consulta: SELECT * FROM empresas</h2>";
        try {
            $empresas = DatabaseConfig::getAllEmpresas();
            $count = count($empresas);
            
            $details = "Registros encontrados: $count\n";
            if ($count > 0) {
                $details .= "\nEjemplo de registro:\n";
                $firstRecord = $empresas[0];
                foreach ($firstRecord as $key => $value) {
                    $details .= "$key: $value\n";
                }
            }
            
            showTestResult(
                'Consulta de Empresas',
                true,
                "Consulta ejecutada correctamente. $count registros encontrados.",
                $details
            );
        } catch (Exception $e) {
            showTestResult(
                'Consulta de Empresas',
                false,
                'Error en consulta: ' . $e->getMessage(),
                'Verifica que la tabla empresas exista y tenga datos'
            );
        }

        // Prueba 4: Consulta de facturas por códigos
        echo "<h2>4. Consulta: SELECT * FROM view_facturas WHERE codigo IN (...)</h2>";
        $testCodigos = ['001', '002', '003', 'TEST001', 'TEST002'];
        try {
            $facturas = DatabaseConfig::getFacturasByCodigos($testCodigos);
            $count = count($facturas);
            
            $details = "Códigos buscados: " . implode(', ', $testCodigos) . "\n";
            $details .= "Registros encontrados: $count\n";
            
            if ($count > 0) {
                $details .= "\nEjemplo de registro:\n";
                $firstRecord = $facturas[0];
                foreach ($firstRecord as $key => $value) {
                    $displayValue = strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value;
                    $details .= "$key: $displayValue\n";
                }
            }
            
            showTestResult(
                'Consulta de Facturas por Códigos',
                true,
                "Consulta ejecutada correctamente. $count registros encontrados.",
                $details
            );
        } catch (Exception $e) {
            showTestResult(
                'Consulta de Facturas por Códigos',
                false,
                'Error en consulta: ' . $e->getMessage(),
                'Verifica que la vista view_facturas exista y tenga datos'
            );
        }

        // Prueba 5: Validación de parámetros
        echo "<h2>5. Validación de Parámetros</h2>";
        
        // Parámetros válidos
        $validParams = [
            'codigo' => ['001', '002', '003'],
            'empresa_id' => 1,
            'fecha_inicio' => '2024-01-01'
        ];
        
        $errors = ParameterValidator::validate($validParams);
        if (empty($errors)) {
            showTestResult(
                'Validación de Parámetros Válidos',
                true,
                'Parámetros válidos aceptados correctamente',
                'Parámetros probados: ' . json_encode($validParams, JSON_PRETTY_PRINT)
            );
        } else {
            showTestResult(
                'Validación de Parámetros Válidos',
                false,
                'Error con parámetros válidos: ' . implode(', ', $errors),
                'Parámetros probados: ' . json_encode($validParams, JSON_PRETTY_PRINT)
            );
        }
        
        // Parámetros inválidos
        $invalidParams = [
            'codigo' => 'not_an_array',
            'empresa_id' => 'not_a_number',
            'fecha_inicio' => 'invalid_date'
        ];
        
        $errors = ParameterValidator::validate($invalidParams);
        if (!empty($errors)) {
            showTestResult(
                'Validación de Parámetros Inválidos',
                true,
                'Parámetros inválidos rechazados correctamente (' . count($errors) . ' errores detectados)',
                'Errores encontrados:\n' . implode('\n', $errors)
            );
        } else {
            showTestResult(
                'Validación de Parámetros Inválidos',
                false,
                'Error: Parámetros inválidos no fueron rechazados',
                'Parámetros probados: ' . json_encode($invalidParams, JSON_PRETTY_PRINT)
            );
        }

        // Prueba 6: Configuración del sistema
        echo "<h2>6. Validación de Configuración</h2>";
        $configErrors = Config::validate();
        if (empty($configErrors)) {
            showTestResult(
                'Configuración del Sistema',
                true,
                'Configuración del sistema válida',
                'Todas las configuraciones están correctas'
            );
        } else {
            showTestResult(
                'Configuración del Sistema',
                false,
                'Errores de configuración encontrados',
                'Errores:\n' . implode('\n', $configErrors)
            );
        }

        // Mostrar resumen
        echo "<div class='summary'>";
        echo "<h2>📊 Resumen de Pruebas</h2>";
        echo "<p><strong>Total de pruebas:</strong> $totalTests</p>";
        echo "<p><strong>Pruebas exitosas:</strong> $passedTests</p>";
        echo "<p><strong>Pruebas fallidas:</strong> " . ($totalTests - $passedTests) . "</p>";
        
        if ($totalTests > 0) {
            $percentage = round(($passedTests / $totalTests) * 100, 2);
            echo "<p><strong>Porcentaje de éxito:</strong> $percentage%</p>";
            
            if ($percentage == 100) {
                echo "<p style='color: green; font-weight: bold;'>🎉 ¡Todas las pruebas pasaron! El sistema está listo para usar.</p>";
            } elseif ($percentage >= 80) {
                echo "<p style='color: orange; font-weight: bold;'>⚠️ La mayoría de pruebas pasaron, pero hay algunos problemas menores.</p>";
            } else {
                echo "<p style='color: red; font-weight: bold;'>❌ Hay problemas significativos que necesitan ser resueltos.</p>";
            }
        }
        echo "</div>";

        // Mostrar pruebas fallidas
        $failedTests = array_filter($testResults, function($test) {
            return !$test['success'];
        });
        
        if (!empty($failedTests)) {
            echo "<div class='test-section error'>";
            echo "<h3>❌ Pruebas Fallidas</h3>";
            foreach ($failedTests as $test) {
                echo "<p><strong>{$test['name']}:</strong> {$test['message']}</p>";
            }
            echo "</div>";
        }

        // Instrucciones de solución
        if ($passedTests < $totalTests) {
            echo "<div class='test-section info'>";
            echo "<h3>🔧 Pasos para Solucionar Problemas</h3>";
            echo "<ol>";
            echo "<li><strong>Configurar variables de entorno:</strong> Copia <code>.env.example</code> a <code>.env</code> y ajusta los valores de conexión a la base de datos.</li>";
            echo "<li><strong>Crear la base de datos:</strong> Ejecuta el script <code>database/schema.sql</code> en tu servidor MySQL.</li>";
            echo "<li><strong>Verificar permisos:</strong> Asegúrate de que el usuario de base de datos tenga permisos de lectura/escritura.</li>";
            echo "<li><strong>Verificar servidor:</strong> Confirma que MySQL esté ejecutándose y sea accesible.</li>";
            echo "</ol>";
            echo "</div>";
        }
        ?>

        <div class="test-section info">
            <h3>📚 Documentación</h3>
            <p>Para más información sobre la configuración y uso del sistema, consulta:</p>
            <ul>
                <li><strong>README_DATABASE.md</strong> - Guía completa de instalación y uso</li>
                <li><strong>config/database.php</strong> - Clase principal de base de datos</li>
                <li><strong>config/config.php</strong> - Configuración general del sistema</li>
                <li><strong>database/schema.sql</strong> - Estructura de base de datos</li>
            </ul>
        </div>

        <div class="test-section info">
            <h3>🚀 Próximos Pasos</h3>
            <p>Una vez que todas las pruebas pasen:</p>
            <ol>
                <li>Integra las clases PHP con tu aplicación React</li>
                <li>Usa <code>DatabaseConfig::getAllEmpresas()</code> para obtener empresas</li>
                <li>Usa <code>DatabaseConfig::getFacturasByCodigos($codigos)</code> para obtener facturas</li>
                <li>Implementa la validación de parámetros con <code>ParameterValidator::validate()</code></li>
            </ol>
        </div>
    </div>
</body>
</html>