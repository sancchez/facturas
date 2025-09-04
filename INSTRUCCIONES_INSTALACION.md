# 🚀 Instrucciones de Instalación y Ejecución

## ⚠️ Requisitos Previos

Para ejecutar las pruebas y usar la configuración de base de datos, necesitas:

### 1. PHP (Requerido)
- **Descargar PHP:** https://www.php.net/downloads.php
- **Versión recomendada:** PHP 8.0 o superior
- **Extensiones necesarias:** PDO, PDO_MySQL

#### Instalación de PHP en Windows:
1. Descarga PHP desde https://windows.php.net/download/
2. Extrae el archivo ZIP en `C:\php`
3. Agrega `C:\php` a las variables de entorno PATH
4. Copia `php.ini-development` a `php.ini`
5. Habilita las extensiones PDO en `php.ini`:
   ```ini
   extension=pdo_mysql
   extension=mysqli
   ```

### 2. MySQL/MariaDB (Requerido)
- **MySQL:** https://dev.mysql.com/downloads/mysql/
- **XAMPP (incluye MySQL y PHP):** https://www.apachefriends.org/
- **WampServer:** https://www.wampserver.com/

## 📋 Pasos de Instalación

### Paso 1: Configurar Variables de Entorno

1. **Copia el archivo de configuración:**
   ```bash
   copy .env.example .env
   ```

2. **Edita el archivo `.env`** con tus datos de base de datos:
   ```env
   DB_HOST=localhost
   DB_NAME=facturas_db
   DB_USER=root
   DB_PASS=tu_contraseña
   ```

### Paso 2: Crear la Base de Datos

#### Opción A: Usando línea de comandos
```bash
mysql -u root -p < database/schema.sql
```

#### Opción B: Usando phpMyAdmin
1. Abre phpMyAdmin en tu navegador
2. Crea una nueva base de datos llamada `facturas_db`
3. Importa el archivo `database/schema.sql`

#### Opción C: Usando MySQL Workbench
1. Abre MySQL Workbench
2. Conecta a tu servidor MySQL
3. Ejecuta el contenido del archivo `database/schema.sql`

### Paso 3: Verificar la Instalación

#### Opción A: Usando el navegador (Recomendado)
1. **Inicia el servidor PHP:**
   - Doble clic en `start-server.bat`
   - O ejecuta: `php -S localhost:8000 -t public`

2. **Abre tu navegador y ve a:**
   ```
   http://localhost:8000/test-database.php
   ```

3. **Verifica que todas las pruebas pasen** ✅

#### Opción B: Usando línea de comandos
```bash
php tests/database_test.php
```

## 🔧 Solución de Problemas Comunes

### Error: "php no se reconoce como comando"
**Solución:** PHP no está instalado o no está en el PATH
1. Instala PHP siguiendo las instrucciones arriba
2. Agrega PHP al PATH de Windows
3. Reinicia la terminal/PowerShell

### Error: "Could not find driver"
**Solución:** Extensión PDO_MySQL no está habilitada
1. Edita `php.ini`
2. Descomenta la línea: `extension=pdo_mysql`
3. Reinicia el servidor web

### Error: "Connection refused" o "Access denied"
**Solución:** Problemas de conexión a MySQL
1. Verifica que MySQL esté ejecutándose
2. Confirma usuario y contraseña en `.env`
3. Verifica que el usuario tenga permisos en la base de datos

### Error: "Table doesn't exist"
**Solución:** Base de datos no creada
1. Ejecuta el script `database/schema.sql`
2. Verifica que la base de datos `facturas_db` exista
3. Confirma que todas las tablas se crearon correctamente

## 📊 Verificación de Funcionamiento

Una vez completada la instalación, deberías poder:

### ✅ Consultas SQL Funcionando
1. **`SELECT * FROM empresas`** - Debe retornar 3 empresas de ejemplo
2. **`SELECT * FROM view_facturas WHERE codigo IN ('001', '002')`** - Debe retornar facturas específicas

### ✅ Funciones PHP Disponibles
```php
// Obtener todas las empresas
$empresas = DatabaseConfig::getAllEmpresas();

// Obtener facturas por códigos
$facturas = DatabaseConfig::getFacturasByCodigos(['001', '002', '003']);

// Validar parámetros
$errores = ParameterValidator::validate($parametros);
```

## 🎯 Datos de Prueba Incluidos

La base de datos incluye datos de ejemplo:

### Empresas (3 registros)
- EMP001: Empresa de Servicios Públicos del Norte S.A.S
- EMP002: Acueducto y Alcantarillado del Sur LTDA  
- EMP003: Servicios Integrales del Oriente S.A

### Facturas (5 registros)
- **001**: 250730538B - ING IMPORTAIN S.A.S - $258,200
- **002**: 250730539A - JUAN CARLOS RODRIGUEZ - $178,500
- **003**: 250730540C - MARIA FERNANDA LOPEZ - $214,200
- **004**: 250730541D - COMERCIALIZADORA DEL VALLE - $380,800
- **005**: 250630542E - JUAN CARLOS RODRIGUEZ - $172,550

## 🔗 Integración con React

Para integrar con tu aplicación React, actualiza `src/api/invoiceAPI.ts`:

```typescript
// Obtener facturas por códigos
export const getFacturasByCodigos = async (codigos: string[]) => {
  const response = await fetch('/api/facturas-by-codigos.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ codigos })
  });
  return response.json();
};

// Obtener todas las empresas
export const getAllEmpresas = async () => {
  const response = await fetch('/api/empresas.php');
  return response.json();
};
```

## 📚 Archivos Importantes

- **`config/database.php`** - Clase principal de base de datos
- **`config/config.php`** - Configuración general del sistema
- **`database/schema.sql`** - Estructura completa de base de datos
- **`tests/database_test.php`** - Pruebas automatizadas
- **`public/test-database.php`** - Pruebas desde navegador
- **`README_DATABASE.md`** - Documentación completa

## 🆘 Soporte

Si tienes problemas:

1. **Ejecuta las pruebas:** `http://localhost:8000/test-database.php`
2. **Revisa los logs** en la carpeta `logs/`
3. **Verifica la configuración** en `.env`
4. **Confirma la estructura** de base de datos

---

**¡Una vez completados estos pasos, las consultas SQL funcionarán perfectamente!** 🎉

```sql
-- Estas consultas estarán listas para usar:
SELECT * FROM empresas;
SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003');
```