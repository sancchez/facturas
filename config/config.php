<?php
/**
 * Archivo de configuración principal del sistema
 * Configuración para asegurar el correcto funcionamiento de las consultas SQL y la aplicación
 */

// Configuración de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuración de zona horaria
date_default_timezone_set('America/Bogota');

// Configuración de base de datos
define('DB_CONFIG', [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'dbname' => $_ENV['DB_NAME'] ?? 'facturas_db',
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASS'] ?? '',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]
]);

// Configuración de consultas SQL validadas
define('SQL_QUERIES', [
    'GET_ALL_EMPRESAS' => 'SELECT * FROM empresas',
    'GET_FACTURAS_BY_CODIGO' => 'SELECT * FROM view_facturas WHERE codigo IN (%s)',
    'GET_FACTURA_BY_ID' => 'SELECT * FROM view_facturas WHERE id = ?',
    'GET_EMPRESA_BY_ID' => 'SELECT * FROM empresas WHERE id = ?'
]);

// Configuración de validación de parámetros
define('PARAM_VALIDATION', [
    'codigo' => [
        'type' => 'array',
        'required' => true,
        'max_items' => 100,
        'item_pattern' => '/^[A-Za-z0-9_-]+$/'
    ],
    'empresa_id' => [
        'type' => 'integer',
        'required' => false,
        'min' => 1
    ],
    'fecha_inicio' => [
        'type' => 'date',
        'required' => false,
        'format' => 'Y-m-d'
    ],
    'fecha_fin' => [
        'type' => 'date',
        'required' => false,
        'format' => 'Y-m-d'
    ]
]);

// Configuración de seguridad
define('SECURITY_CONFIG', [
    'max_query_time' => 30, // segundos
    'max_results' => 1000,
    'allowed_origins' => [
        'http://localhost:3000',
        'http://localhost:5173',
        'http://127.0.0.1:3000',
        'http://127.0.0.1:5173'
    ],
    'rate_limit' => [
        'requests_per_minute' => 60,
        'requests_per_hour' => 1000
    ]
]);

// Configuración de logging
define('LOG_CONFIG', [
    'enabled' => true,
    'level' => 'INFO', // DEBUG, INFO, WARNING, ERROR
    'file' => __DIR__ . '/../logs/app.log',
    'max_size' => 10 * 1024 * 1024, // 10MB
    'rotate' => true
]);

/**
 * Clase para manejo de configuración
 */
class Config {
    private static $config = [];
    
    /**
     * Carga la configuración desde archivo .env si existe
     */
    public static function loadEnv($envFile = null) {
        $envFile = $envFile ?? __DIR__ . '/../.env';
        
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value, '"\' ');
                }
            }
        }
    }
    
    /**
     * Obtiene un valor de configuración
     */
    public static function get($key, $default = null) {
        return self::$config[$key] ?? $default;
    }
    
    /**
     * Establece un valor de configuración
     */
    public static function set($key, $value) {
        self::$config[$key] = $value;
    }
    
    /**
     * Valida la configuración del sistema
     */
    public static function validate() {
        $errors = [];
        
        // Validar configuración de base de datos
        $dbConfig = DB_CONFIG;
        if (empty($dbConfig['host'])) {
            $errors[] = 'DB_HOST no está configurado';
        }
        if (empty($dbConfig['dbname'])) {
            $errors[] = 'DB_NAME no está configurado';
        }
        
        // Validar directorio de logs
        $logDir = dirname(LOG_CONFIG['file']);
        if (!is_dir($logDir)) {
            if (!mkdir($logDir, 0755, true)) {
                $errors[] = 'No se puede crear el directorio de logs: ' . $logDir;
            }
        }
        
        return $errors;
    }
}

/**
 * Clase para validación de parámetros
 */
class ParameterValidator {
    /**
     * Valida parámetros según la configuración
     */
    public static function validate($params) {
        $errors = [];
        $validationRules = PARAM_VALIDATION;
        
        foreach ($validationRules as $param => $rules) {
            $value = $params[$param] ?? null;
            
            // Verificar si es requerido
            if ($rules['required'] && ($value === null || $value === '')) {
                $errors[] = "El parámetro '$param' es requerido";
                continue;
            }
            
            // Si no es requerido y está vacío, continuar
            if (!$rules['required'] && ($value === null || $value === '')) {
                continue;
            }
            
            // Validar tipo
            switch ($rules['type']) {
                case 'array':
                    if (!is_array($value)) {
                        $errors[] = "El parámetro '$param' debe ser un array";
                    } else {
                        if (isset($rules['max_items']) && count($value) > $rules['max_items']) {
                            $errors[] = "El parámetro '$param' no puede tener más de {$rules['max_items']} elementos";
                        }
                        if (isset($rules['item_pattern'])) {
                            foreach ($value as $item) {
                                if (!preg_match($rules['item_pattern'], $item)) {
                                    $errors[] = "El elemento '$item' en '$param' no tiene un formato válido";
                                }
                            }
                        }
                    }
                    break;
                    
                case 'integer':
                    if (!is_numeric($value) || (int)$value != $value) {
                        $errors[] = "El parámetro '$param' debe ser un número entero";
                    } else {
                        $intValue = (int)$value;
                        if (isset($rules['min']) && $intValue < $rules['min']) {
                            $errors[] = "El parámetro '$param' debe ser mayor o igual a {$rules['min']}";
                        }
                        if (isset($rules['max']) && $intValue > $rules['max']) {
                            $errors[] = "El parámetro '$param' debe ser menor o igual a {$rules['max']}";
                        }
                    }
                    break;
                    
                case 'date':
                    $format = $rules['format'] ?? 'Y-m-d';
                    $date = DateTime::createFromFormat($format, $value);
                    if (!$date || $date->format($format) !== $value) {
                        $errors[] = "El parámetro '$param' debe tener el formato de fecha '$format'";
                    }
                    break;
            }
        }
        
        return $errors;
    }
}

// Cargar configuración de entorno
Config::loadEnv();

// Validar configuración al cargar
$configErrors = Config::validate();
if (!empty($configErrors)) {
    error_log('Errores de configuración: ' . implode(', ', $configErrors));
}
?>