<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧾 Generador de Facturas - Sistema Funcional</title>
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
        
        .content {
            padding: 30px;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid #e0e0e0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        select, input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        select:focus, input:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
        }
        
        .result-section {
            margin-top: 30px;
            padding: 25px;
            background: #e8f4fd;
            border-radius: 10px;
            border-left: 5px solid #3498db;
        }
        
        .success {
            background: #d4edda;
            border-left-color: #27ae60;
            color: #155724;
        }
        
        .error {
            background: #f8d7da;
            border-left-color: #e74c3c;
            color: #721c24;
        }
        
        .factura-preview {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid #ddd;
        }
        
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .cliente-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .actions {
            margin-top: 20px;
            text-align: center;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #27ae60, #229954);
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 Generador de Facturas</h1>
            <p>Sistema funcional de generación automática de facturas</p>
        </div>
        
        <div class="content">
            <div class="form-section">
                <h3>📋 Generar Nueva Factura</h3>
                <form id="facturaForm">
                    <div class="grid">
                        <div class="form-group">
                            <label for="cliente">Cliente:</label>
                            <select id="cliente" name="cliente_id" required>
                                <option value="">Seleccionar cliente...</option>
                            </select>
                            <div id="clienteInfo" class="cliente-info" style="display: none;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="lecturaActual">Lectura Actual del Medidor:</label>
                            <input type="number" id="lecturaActual" name="lectura_actual" required min="0" placeholder="Ej: 1450">
                        </div>
                    </div>
                    
                    <div class="grid">
                        <div class="form-group">
                            <label for="periodo">Período de Facturación:</label>
                            <input type="month" id="periodo" name="periodo" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="empresa">Empresa:</label>
                            <select id="empresa" name="empresa_id">
                                <option value="1">Empresa de Servicios Públicos del Norte S.A.S</option>
                                <option value="2">Acueducto y Alcantarillado del Sur LTDA</option>
                                <option value="3">Servicios Integrales del Oriente S.A</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="actions">
                        <button type="submit" class="btn" id="generarBtn">
                            🔄 Generar Factura
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p>Generando factura...</p>
            </div>
            
            <div id="resultado"></div>
        </div>
    </div>
    
    <script>
        // Cargar clientes al iniciar
        document.addEventListener('DOMContentLoaded', function() {
            cargarClientes();
            
            // Establecer período actual
            const ahora = new Date();
            const periodo = ahora.getFullYear() + '-' + String(ahora.getMonth() + 1).padStart(2, '0');
            document.getElementById('periodo').value = periodo;
        });
        
        // Cargar lista de clientes
        async function cargarClientes() {
            try {
                const response = await fetch('api-examples/generar-factura.php');
                const data = await response.json();
                
                if (data.success) {
                    const select = document.getElementById('cliente');
                    data.clientes.forEach(cliente => {
                        const option = document.createElement('option');
                        option.value = cliente.id;
                        option.textContent = `${cliente.nombre} (${cliente.tipo_usuario} - Estrato ${cliente.estrato})`;
                        option.dataset.cliente = JSON.stringify(cliente);
                        select.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error cargando clientes:', error);
            }
        }
        
        // Mostrar información del cliente seleccionado
        document.getElementById('cliente').addEventListener('change', function() {
            const clienteInfo = document.getElementById('clienteInfo');
            
            if (this.value) {
                const cliente = JSON.parse(this.selectedOptions[0].dataset.cliente);
                clienteInfo.innerHTML = `
                    <strong>Información del Cliente:</strong><br>
                    <strong>Tipo:</strong> ${cliente.tipo_usuario}<br>
                    <strong>Estrato:</strong> ${cliente.estrato}<br>
                    <strong>Cuenta:</strong> ${cliente.numero_cuenta}
                `;
                clienteInfo.style.display = 'block';
            } else {
                clienteInfo.style.display = 'none';
            }
        });
        
        // Manejar envío del formulario
        document.getElementById('facturaForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // Mostrar loading
            document.getElementById('loading').style.display = 'block';
            document.getElementById('generarBtn').disabled = true;
            document.getElementById('resultado').innerHTML = '';
            
            try {
                const response = await fetch('api-examples/generar-factura.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarExito(result);
                } else {
                    mostrarError(result.error || 'Error desconocido');
                }
                
            } catch (error) {
                mostrarError('Error de conexión: ' + error.message);
            } finally {
                document.getElementById('loading').style.display = 'none';
                document.getElementById('generarBtn').disabled = false;
            }
        });
        
        function mostrarExito(result) {
            const factura = result.factura;
            document.getElementById('resultado').innerHTML = `
                <div class="result-section success">
                    <h3>✅ Factura Generada Exitosamente</h3>
                    <div class="factura-preview">
                        <h4>📄 Factura ${factura.codigo}</h4>
                        <p><strong>Número:</strong> ${factura.numero_factura}</p>
                        <p><strong>Cliente:</strong> ${factura.cliente_nombre}</p>
                        <p><strong>Consumo:</strong> ${factura.consumo_total} m³</p>
                        <p><strong>Total:</strong> $${factura.total.toLocaleString()}</p>
                        <p><strong>Emisión:</strong> ${factura.fecha_emision}</p>
                        <p><strong>Vencimiento:</strong> ${factura.fecha_vencimiento}</p>
                    </div>
                    <div class="actions">
                        <button class="btn" onclick="verFactura('${factura.codigo}')">
                            👁️ Ver Factura Completa
                        </button>
                        <button class="btn btn-secondary" onclick="location.reload()">
                            🔄 Generar Otra Factura
                        </button>
                    </div>
                </div>
            `;
        }
        
        function mostrarError(mensaje) {
            document.getElementById('resultado').innerHTML = `
                <div class="result-section error">
                    <h3>❌ Error al Generar Factura</h3>
                    <p>${mensaje}</p>
                </div>
            `;
        }
        
        function verFactura(codigo) {
            // Abrir la factura en una nueva ventana
            window.open(`ver-factura.php?codigo=${codigo}`, '_blank');
        }
    </script>
</body>
</html>