@echo off
echo ========================================
echo    🚀 SERVIDOR PHP - SISTEMA FACTURACION
echo ========================================
echo.
echo Iniciando servidor PHP local...
echo.
echo 📋 ENLACES DISPONIBLES:
echo.
echo 🚀 GENERADOR DE FACTURAS:
echo    http://localhost:8000/generador-facturas.php
echo.
echo 🧾 DEMOSTRACION COMPLETA:
echo    http://localhost:8000/demo-facturacion.php
echo.
echo 🔧 PRUEBAS DE BASE DE DATOS:
echo    http://localhost:8000/test-database.php
echo.
echo ⚡ EJEMPLOS DE API:
echo    http://localhost:8000/api-examples/
echo.
echo ========================================
echo Presiona Ctrl+C para detener el servidor
echo ========================================
echo.
php -S localhost:8000 -t public
pause