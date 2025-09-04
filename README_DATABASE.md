# Configuración de Base de Datos para Consultas SQL

Este documento describe la configuración creada para asegurar el correcto funcionamiento de las consultas SQL:
- `SELECT * FROM empresas`
- `SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})`

## 📁 Archivos Creados

### 1. Configuración Principal
- **`config/database.php`** - Clase principal para manejo de base de datos
- **`config/config.php`** - Configuración general del sistema
- **`.env.example`** - Plantilla de variables de entorno

### 2. Base de Datos
- **`database/schema.sql`** - Estructura completa de la base de datos

### 3. Pruebas
- **`tests/database_test.php`** - Archivo de pruebas para validar funcionamiento

## 🚀 Instalación y Configuración

### Paso 1: Configurar Variables de Entorno

1. Copia el archivo `.env.example` a `.env`:
```bash
cp .env.example .env
```

2. Edita el archivo `.env` con tus datos de base de datos:
```env
DB_HOST=localhost
DB_NAME=facturas_db
DB_USER=tu_usuario
DB_PASS=tu_contraseña
```

### Paso 2: Crear la Base de Datos

1. Ejecuta el script SQL para crear la estructura:
```sql
mysql -u tu_usuario -p < database/schema.sql
```

O importa el archivo `database/schema.sql` usando phpMyAdmin o tu herramienta preferida.

### Paso 3: Verificar la Instalación

Ejecuta las pruebas para verificar que todo funciona correctamente:
```bash
php tests/database_test.php
```

## 📊 Estructura de la Base de Datos

### Tablas Principales

1. **`empresas`** - Información de las empresas
   - `id`, `codigo`, `nombre`, `nit`, `direccion`, etc.

2. **`clientes`** - Información de los clientes
   - `id`, `codigo`, `nombre`, `documento`, `direccion`, etc.

3. **`facturas`** - Facturas emitidas
   - `id`, `codigo`, `numero_factura`, `empresa_id`, `cliente_id`, etc.

4. **`factura_detalles`** - Detalles de cada factura
   - `id`, `factura_id`, `servicio_id`, `descripcion`, `cantidad`, etc.

5. **`servicios`** - Catálogo de servicios
   - `id`, `codigo`, `nombre`, `tipo`, `valor_unitario`, etc.

### Vista Principal

**`view_facturas`** - Vista que combina información de facturas, empresas y clientes:
- Datos completos de la factura
- Información de la empresa emisora
- Datos del cliente
- Información de consumo

## 🔧 Uso de las Clases PHP

### DatabaseConfig

```php
<?php
require_once 'config/database.php';

// Obtener todas las empresas
$empresas = DatabaseConfig::getAllEmpresas();

// Obtener facturas por códigos
$codigos = ['001', '002', '003'];
$facturas = DatabaseConfig::getFacturasByCodigos($codigos);

// Validar estructura de base de datos
DatabaseConfig::validateDatabaseStructure();

// Ejecutar pruebas
$resultados = DatabaseConfig::testQueries();
?>
```

### Validación de Parámetros

```php
<?php
require_once 'config/config.php';

// Validar parámetros de entrada
$params = [
    'codigo' => ['001', '002', '003'],
    'empresa_id' => 1,
    'fecha_inicio' => '2024-01-01'
];

$errores = ParameterValidator::validate($params);
if (empty($errores)) {
    echo "Parámetros válidos";
} else {
    echo "Errores: " . implode(', ', $errores);
}
?>
```

## 📝 Ejemplos de Consultas SQL

### 1. Obtener todas las empresas
```sql
SELECT * FROM empresas;
```

### 2. Obtener facturas por códigos específicos
```sql
-- Reemplazar $P{codigo} con códigos específicos
SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003');
```

### 3. Consultas adicionales útiles
```sql
-- Facturas de una empresa específica
SELECT * FROM view_facturas WHERE empresa_codigo = 'EMP001';

-- Facturas pendientes
SELECT * FROM view_facturas WHERE estado = 'Pendiente';

-- Facturas de un período específico
SELECT * FROM view_facturas 
WHERE año_facturacion = 2025 AND mes_facturacion = 'JULIO';

-- Facturas de un cliente específico
SELECT * FROM view_facturas WHERE cliente_codigo = 'CLI001';
```

## 🔒 Características de Seguridad

### Consultas Preparadas
Todas las consultas utilizan declaraciones preparadas para prevenir inyección SQL:

```php
$stmt = $pdo->prepare("SELECT * FROM view_facturas WHERE codigo IN ($placeholders)");
$stmt->execute($codigos);
```

### Validación de Parámetros
- Validación de tipos de datos
- Límites en cantidad de elementos
- Patrones de formato para códigos
- Validación de fechas

### Límites de Seguridad
- Tiempo máximo de consulta: 30 segundos
- Máximo de resultados: 1000 registros
- Límite de códigos por consulta: 100 elementos

## 🧪 Pruebas Automatizadas

El archivo `tests/database_test.php` incluye pruebas para:

1. **Conexión a la base de datos**
2. **Validación de estructura**
3. **Consulta de empresas**
4. **Consulta de facturas por códigos**
5. **Validación de parámetros**
6. **Configuración del sistema**

### Ejecutar Pruebas
```bash
# Desde línea de comandos
php tests/database_test.php

# Los resultados se guardan en logs/database_test_YYYY-MM-DD_HH-mm-ss.log
```

## 📋 Datos de Ejemplo

La base de datos incluye datos de ejemplo:

### Empresas
- **EMP001**: Empresa de Servicios Públicos del Norte S.A.S
- **EMP002**: Acueducto y Alcantarillado del Sur LTDA
- **EMP003**: Servicios Integrales del Oriente S.A

### Clientes
- **CLI001**: JUAN CARLOS RODRIGUEZ MARTINEZ (Residencial)
- **CLI002**: ING IMPORTAIN S.A.S (Comercial)
- **CLI003**: MARIA FERNANDA LOPEZ GARCIA (Residencial)
- **CLI004**: COMERCIALIZADORA DEL VALLE LTDA (Comercial)

### Facturas
- **001**: 250730538B - ING IMPORTAIN S.A.S - $258,200
- **002**: 250730539A - JUAN CARLOS RODRIGUEZ - $178,500
- **003**: 250730540C - MARIA FERNANDA LOPEZ - $214,200
- **004**: 250730541D - COMERCIALIZADORA DEL VALLE - $380,800
- **005**: 250630542E - JUAN CARLOS RODRIGUEZ - $172,550

## 🔧 Integración con la Aplicación React

Para integrar con tu aplicación React existente, actualiza el archivo `src/api/invoiceAPI.ts`:

```typescript
// Función para obtener facturas por códigos
export const getFacturasByCodigos = async (codigos: string[]): Promise<any[]> => {
  const response = await fetch('/api/facturas-by-codigos.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ codigos }),
  });
  
  if (!response.ok) {
    throw new Error('Error al obtener facturas por códigos');
  }
  
  return response.json();
};

// Función para obtener todas las empresas
export const getAllEmpresas = async (): Promise<any[]> => {
  const response = await fetch('/api/empresas.php');
  
  if (!response.ok) {
    throw new Error('Error al obtener empresas');
  }
  
  return response.json();
};
```

## 🚨 Solución de Problemas

### Error de Conexión
1. Verifica las credenciales en `.env`
2. Asegúrate de que MySQL esté ejecutándose
3. Verifica que la base de datos `facturas_db` exista

### Tablas No Encontradas
1. Ejecuta el script `database/schema.sql`
2. Verifica que todas las tablas se crearon correctamente

### Errores de Permisos
1. Asegúrate de que el usuario de base de datos tenga permisos de lectura/escritura
2. Verifica permisos de archivos en el directorio `logs/`

### Consultas Lentas
1. Verifica que los índices estén creados
2. Limita la cantidad de códigos en las consultas
3. Usa paginación para resultados grandes

## 📞 Soporte

Si encuentras problemas:
1. Ejecuta las pruebas: `php tests/database_test.php`
2. Revisa los logs en `logs/`
3. Verifica la configuración en `.env`
4. Asegúrate de que la estructura de base de datos esté completa

---

**¡La configuración está lista para usar!** 🎉

Las consultas `SELECT * FROM empresas` y `SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})` ahora funcionarán correctamente con la estructura y configuración proporcionada.