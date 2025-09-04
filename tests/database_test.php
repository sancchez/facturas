<?php
/**
 * Archivo de pruebas para verificar el correcto funcionamiento de las consultas SQL
 * Ejecutar desde línea de comandos: php tests/database_test.php
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

class DatabaseTest {
    private $testResults = [];
    
    public function __construct() {
        echo "\n=== PRUEBAS DE BASE DE DATOS ===\n";
        echo "Iniciando pruebas de configuración y consultas SQL...\n\n";
    }
    
    /**
     * Ejecuta todas las pruebas
     */
    public function runAllTests() {
        $this->testDatabaseConnection();
        $this->testDatabaseStructure();
        $this->testEmpresasQuery();
        $this->testFacturasQuery();
        $this->testParameterValidation();
        $this->testConfigValidation();
        
        $this->printResults();
    }
    
    /**
     * Prueba la conexión a la base de datos
     */
    private function testDatabaseConnection() {
        echo "[TEST] Probando conexión a la base de datos...\n";
        
        try {
            $connection = DatabaseConfig::getConnection();
            $this->addResult('database_connection', true, 'Conexión exitosa');
            echo "✓ Conexión establecida correctamente\n\n";
        } catch (Exception $e) {
            $this->addResult('database_connection', false, $e->getMessage());
            echo "✗ Error de conexión: " . $e->getMessage() . "\n\n";
        }
    }
    
    /**
     * Prueba la estructura de la base de datos
     */
    private function testDatabaseStructure() {
        echo "[TEST] Validando estructura de la base de datos...\n";
        
        try {
            DatabaseConfig::validateDatabaseStructure();
            $this->addResult('database_structure', true, 'Estructura válida');
            echo "✓ Estructura de base de datos válida\n\n";
        } catch (Exception $e) {
            $this->addResult('database_structure', false, $e->getMessage());
            echo "✗ Error en estructura: " . $e->getMessage() . "\n\n";
        }
    }
    
    /**
     * Prueba la consulta SELECT * FROM empresas
     */
    private function testEmpresasQuery() {
        echo "[TEST] Probando consulta: SELECT * FROM empresas\n";
        
        try {
            $empresas = DatabaseConfig::getAllEmpresas();
            $count = count($empresas);
            $this->addResult('empresas_query', true, "Consulta exitosa, $count registros encontrados");
            echo "✓ Consulta ejecutada correctamente\n";
            echo "  - Registros encontrados: $count\n";
            
            if ($count > 0) {
                echo "  - Ejemplo de registro:\n";
                $firstRecord = $empresas[0];
                foreach ($firstRecord as $key => $value) {
                    echo "    $key: $value\n";
                }
            }
            echo "\n";
        } catch (Exception $e) {
            $this->addResult('empresas_query', false, $e->getMessage());
            echo "✗ Error en consulta: " . $e->getMessage() . "\n\n";
        }
    }
    
    /**
     * Prueba la consulta SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})
     */
    private function testFacturasQuery() {
        echo "[TEST] Probando consulta: SELECT * FROM view_facturas WHERE codigo IN (...)\n";
        
        // Códigos de prueba
        $testCodigos = ['001', '002', '003', 'TEST001', 'TEST002'];
        
        try {
            $facturas = DatabaseConfig::getFacturasByCodigos($testCodigos);
            $count = count($facturas);
            $this->addResult('facturas_query', true, "Consulta exitosa, $count registros encontrados");
            echo "✓ Consulta ejecutada correctamente\n";
            echo "  - Códigos buscados: " . implode(', ', $testCodigos) . "\n";
            echo "  - Registros encontrados: $count\n";
            
            if ($count > 0) {
                echo "  - Ejemplo de registro:\n";
                $firstRecord = $facturas[0];
                foreach ($firstRecord as $key => $value) {
                    $displayValue = strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value;
                    echo "    $key: $displayValue\n";
                }
            }
            echo "\n";
        } catch (Exception $e) {
            $this->addResult('facturas_query', false, $e->getMessage());
            echo "✗ Error en consulta: " . $e->getMessage() . "\n\n";
        }
    }
    
    /**
     * Prueba la validación de parámetros
     */
    private function testParameterValidation() {
        echo "[TEST] Probando validación de parámetros...\n";
        
        // Parámetros válidos
        $validParams = [
            'codigo' => ['001', '002', '003'],
            'empresa_id' => 1,
            'fecha_inicio' => '2024-01-01'
        ];
        
        $errors = ParameterValidator::validate($validParams);
        if (empty($errors)) {
            $this->addResult('parameter_validation_valid', true, 'Parámetros válidos aceptados');
            echo "✓ Parámetros válidos aceptados correctamente\n";
        } else {
            $this->addResult('parameter_validation_valid', false, implode(', ', $errors));
            echo "✗ Error con parámetros válidos: " . implode(', ', $errors) . "\n";
        }
        
        // Parámetros inválidos
        $invalidParams = [
            'codigo' => 'not_an_array',
            'empresa_id' => 'not_a_number',
            'fecha_inicio' => 'invalid_date'
        ];
        
        $errors = ParameterValidator::validate($invalidParams);
        if (!empty($errors)) {
            $this->addResult('parameter_validation_invalid', true, 'Parámetros inválidos rechazados correctamente');
            echo "✓ Parámetros inválidos rechazados correctamente\n";
            echo "  - Errores detectados: " . count($errors) . "\n";
        } else {
            $this->addResult('parameter_validation_invalid', false, 'Parámetros inválidos no fueron rechazados');
            echo "✗ Error: Parámetros inválidos no fueron rechazados\n";
        }
        echo "\n";
    }
    
    /**
     * Prueba la validación de configuración
     */
    private function testConfigValidation() {
        echo "[TEST] Probando validación de configuración...\n";
        
        $configErrors = Config::validate();
        if (empty($configErrors)) {
            $this->addResult('config_validation', true, 'Configuración válida');
            echo "✓ Configuración del sistema válida\n";
        } else {
            $this->addResult('config_validation', false, implode(', ', $configErrors));
            echo "✗ Errores de configuración: " . implode(', ', $configErrors) . "\n";
        }
        echo "\n";
    }
    
    /**
     * Agrega un resultado de prueba
     */
    private function addResult($test, $success, $message) {
        $this->testResults[] = [
            'test' => $test,
            'success' => $success,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Imprime el resumen de resultados
     */
    private function printResults() {
        echo "\n=== RESUMEN DE PRUEBAS ===\n";
        
        $totalTests = count($this->testResults);
        $passedTests = array_filter($this->testResults, function($result) {
            return $result['success'];
        });
        $passedCount = count($passedTests);
        $failedCount = $totalTests - $passedCount;
        
        echo "Total de pruebas: $totalTests\n";
        echo "Pruebas exitosas: $passedCount\n";
        echo "Pruebas fallidas: $failedCount\n";
        echo "Porcentaje de éxito: " . round(($passedCount / $totalTests) * 100, 2) . "%\n\n";
        
        if ($failedCount > 0) {
            echo "PRUEBAS FALLIDAS:\n";
            foreach ($this->testResults as $result) {
                if (!$result['success']) {
                    echo "- {$result['test']}: {$result['message']}\n";
                }
            }
            echo "\n";
        }
        
        echo "=== FIN DE PRUEBAS ===\n";
        
        // Guardar resultados en archivo
        $this->saveResultsToFile();
    }
    
    /**
     * Guarda los resultados en un archivo
     */
    private function saveResultsToFile() {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/database_test_' . date('Y-m-d_H-i-s') . '.log';
        $logContent = "RESULTADOS DE PRUEBAS DE BASE DE DATOS\n";
        $logContent .= "Fecha: " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($this->testResults as $result) {
            $status = $result['success'] ? 'PASS' : 'FAIL';
            $logContent .= "[$status] {$result['test']}: {$result['message']}\n";
        }
        
        file_put_contents($logFile, $logContent);
        echo "Resultados guardados en: $logFile\n";
    }
}

// Ejecutar pruebas si se llama directamente
if (php_sapi_name() === 'cli') {
    $test = new DatabaseTest();
    $test->runAllTests();
} else {
    echo "Este archivo debe ejecutarse desde línea de comandos.\n";
}
?>