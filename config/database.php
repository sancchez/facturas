<?php
/**
 * Archivo de configuración de base de datos
 * Configuración para asegurar el correcto funcionamiento de las consultas SQL
 */

class DatabaseConfig {
    // Configuración de conexión a la base de datos
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'facturas_db';
    private const DB_USER = 'root';
    private const DB_PASS = '';
    private const DB_CHARSET = 'utf8mb4';
    
    private static $connection = null;
    
    /**
     * Obtiene la conexión PDO a la base de datos
     */
    public static function getConnection() {
        if (self::$connection === null) {
            try {
                $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::DB_CHARSET;
                self::$connection = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new Exception("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$connection;
    }
    
    /**
     * Ejecuta la consulta: SELECT * FROM empresas
     * @return array Lista de todas las empresas
     */
    public static function getAllEmpresas() {
        try {
            $pdo = self::getConnection();
            $stmt = $pdo->prepare("SELECT * FROM empresas");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener empresas: " . $e->getMessage());
        }
    }
    
    /**
     * Ejecuta la consulta: SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})
     * @param array $codigos Array de códigos para filtrar
     * @return array Lista de facturas filtradas por código
     */
    public static function getFacturasByCodigos($codigos) {
        try {
            if (empty($codigos) || !is_array($codigos)) {
                throw new InvalidArgumentException("Los códigos deben ser un array no vacío");
            }
            
            $pdo = self::getConnection();
            
            // Crear placeholders para la consulta preparada
            $placeholders = str_repeat('?,', count($codigos) - 1) . '?';
            $sql = "SELECT * FROM view_facturas WHERE codigo IN ($placeholders)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($codigos);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error al obtener facturas por códigos: " . $e->getMessage());
        }
    }
    
    /**
     * Valida la estructura de la base de datos
     * Verifica que las tablas y vistas necesarias existan
     */
    public static function validateDatabaseStructure() {
        try {
            $pdo = self::getConnection();
            
            // Verificar tabla empresas
            $stmt = $pdo->prepare("SHOW TABLES LIKE 'empresas'");
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                throw new Exception("La tabla 'empresas' no existe en la base de datos");
            }
            
            // Verificar vista view_facturas
            $stmt = $pdo->prepare("SHOW TABLES LIKE 'view_facturas'");
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                throw new Exception("La vista 'view_facturas' no existe en la base de datos");
            }
            
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al validar estructura de base de datos: " . $e->getMessage());
        }
    }
    
    /**
     * Ejecuta consultas de prueba para verificar el funcionamiento
     */
    public static function testQueries() {
        $results = [];
        
        try {
            // Probar consulta de empresas
            $empresas = self::getAllEmpresas();
            $results['empresas'] = [
                'status' => 'success',
                'count' => count($empresas),
                'message' => 'Consulta SELECT * FROM empresas ejecutada correctamente'
            ];
        } catch (Exception $e) {
            $results['empresas'] = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
        
        try {
            // Probar consulta de facturas con códigos de ejemplo
            $codigosEjemplo = ['001', '002', '003'];
            $facturas = self::getFacturasByCodigos($codigosEjemplo);
            $results['facturas'] = [
                'status' => 'success',
                'count' => count($facturas),
                'message' => 'Consulta SELECT * FROM view_facturas WHERE codigo IN (...) ejecutada correctamente'
            ];
        } catch (Exception $e) {
            $results['facturas'] = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
        
        return $results;
    }
}

// Configuración adicional para reportes
class ReportConfig {
    /**
     * Configuración para parámetros de reportes
     * Maneja parámetros como $P{codigo} utilizados en herramientas como JasperReports
     */
    public static function processReportParameters($parameters) {
        $processedParams = [];
        
        foreach ($parameters as $key => $value) {
            // Procesar parámetros con formato $P{parametro}
            if (preg_match('/\$P\{(.+)\}/', $key, $matches)) {
                $paramName = $matches[1];
                $processedParams[$paramName] = $value;
            } else {
                $processedParams[$key] = $value;
            }
        }
        
        return $processedParams;
    }
    
    /**
     * Genera consulta SQL con parámetros procesados
     */
    public static function buildParameterizedQuery($baseQuery, $parameters) {
        $processedParams = self::processReportParameters($parameters);
        
        // Reemplazar parámetros en la consulta
        foreach ($processedParams as $param => $value) {
            $placeholder = '$P{' . $param . '}';
            if (is_array($value)) {
                $valueString = "'" . implode("','", $value) . "'";
            } else {
                $valueString = "'$value'";
            }
            $baseQuery = str_replace($placeholder, $valueString, $baseQuery);
        }
        
        return $baseQuery;
    }
}
?>