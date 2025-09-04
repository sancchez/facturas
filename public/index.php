<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏠 Sistema de Facturación - Panel Principal</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 3em;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.3em;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .version {
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            margin-top: 10px;
        }
        
        .content {
            padding: 40px;
        }
        
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            border-color: #3498db;
        }
        
        .card-icon {
            font-size: 3em;
            margin-bottom: 20px;
            display: block;
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.4em;
        }
        
        .card p {
            color: #7f8c8d;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 1px;
        }
        
        .btn:hover {
            background: linear-gradient(135deg, #2980b9, #1f5f8b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn.secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        }
        
        .btn.secondary:hover {
            background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.4);
        }
        
        .btn.success {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        .btn.success:hover {
            background: linear-gradient(135deg, #229954, #1e8449);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        .features {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
        }
        
        .features h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.5em;
        }
        
        .features-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            padding: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .feature-icon {
            font-size: 1.5em;
            margin-right: 15px;
            width: 40px;
            text-align: center;
        }
        
        .sql-queries {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            font-family: 'Courier New', monospace;
        }
        
        .sql-queries h3 {
            margin-bottom: 20px;
            color: #3498db;
        }
        
        .query {
            background: rgba(52, 152, 219, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
        }
        
        .footer {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            color: #7f8c8d;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏠 Sistema de Facturación</h1>
            <p>Panel Principal de Demostración</p>
            <p>Configuración completa para consultas SQL de facturación</p>
            <div class="version">Versión 1.0 - Datos Simulados Completos</div>
        </div>
        
        <div class="content">
            <div class="cards-grid">
                <div class="card">
                    <span class="card-icon">🔄</span>
                    <h3>Generador de Facturas</h3>
                    <p><strong>¡NUEVO!</strong> Sistema funcional para generar facturas dinámicamente con datos reales de la base de datos.</p>
                    <a href="generador-facturas.php" class="btn success">🚀 Generar Facturas</a>
                </div>
                
                <div class="card">
                    <span class="card-icon">🧾</span>
                    <h3>Demostración Completa</h3>
                    <p>Explora el sistema completo con datos simulados de empresas, clientes, facturas y consumos históricos.</p>
                    <a href="demo-facturacion.php" class="btn success">Ver Demostración</a>
                </div>
                
                <div class="card">
                    <span class="card-icon">🔧</span>
                    <h3>Pruebas de Base de Datos</h3>
                    <p>Verifica la configuración y funcionamiento de las consultas SQL principales del sistema.</p>
                    <a href="test-database.php" class="btn">Ejecutar Pruebas</a>
                </div>
                
                <div class="card">
                    <span class="card-icon">⚡</span>
                    <h3>Ejemplos de API</h3>
                    <p>Revisa los endpoints PHP disponibles para integración con aplicaciones frontend.</p>
                    <a href="api-examples/" class="btn secondary">Ver APIs</a>
                </div>
            </div>
            
            <div class="sql-queries">
                <h3>📋 Consultas SQL Principales</h3>
                <div class="query">
                    <strong>Consulta 1:</strong> Obtener todas las empresas<br>
                    <code>SELECT * FROM empresas;</code>
                </div>
                <div class="query">
                    <strong>Consulta 2:</strong> Obtener facturas por códigos específicos<br>
                    <code>SELECT * FROM view_facturas WHERE codigo IN ($P{codigo});</code>
                </div>
                <div class="query">
                    <strong>Ejemplo práctico:</strong><br>
                    <code>SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003');</code>
                </div>
            </div>
            
            <div class="features">
                <h3>✨ Características del Sistema</h3>
                <div class="features-list">
                    <div class="feature-item">
                        <span class="feature-icon">🏢</span>
                        <span><strong>3 Empresas</strong> de servicios públicos</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">👥</span>
                        <span><strong>10 Clientes</strong> (residenciales, comerciales, industriales)</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">📄</span>
                        <span><strong>12 Facturas</strong> con diferentes estados</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🔧</span>
                        <span><strong>5 Servicios</strong> (acueducto, alcantarillado, etc.)</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">📊</span>
                        <span><strong>Consumos históricos</strong> para análisis</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🔒</span>
                        <span><strong>Seguridad</strong> con consultas preparadas</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">⚡</span>
                        <span><strong>Vista optimizada</strong> para reportes</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🎯</span>
                        <span><strong>Parámetros $P{codigo}</strong> compatibles</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Sistema de Facturación - Configuración completa para consultas SQL</p>
            <p>Desarrollado para demostrar el funcionamiento de facturas con datos simulados</p>
        </div>
    </div>
</body>
</html>