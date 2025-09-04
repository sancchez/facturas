# Sistema de Facturación de Servicios Públicos

Este proyecto proporciona una interfaz web moderna para generar facturas de servicios públicos con integración PHP.

## Características

- Diseño fiel a facturas oficiales colombianas
- Componentes modulares y reutilizables
- Integración preparada para PHP
- Generación de PDF
- API endpoints para carga de datos

## Integración con PHP

### 1. Obtener datos de factura
```php
// En tu sistema PHP
$invoiceId = '250730538B';
$url = 'http://localhost:5173/api/invoice/' . $invoiceId;
$invoiceData = json_decode(file_get_contents($url), true);
```

### 2. Generar PDF desde PHP
```php
// Enviar datos a la aplicación para generar PDF
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'http://localhost:5173/api/generate-pdf.php',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($invoiceData),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json']
]);
$pdfData = curl_exec($curl);
curl_close($curl);

// Guardar o enviar el PDF
file_put_contents('factura.pdf', $pdfData);
```

### 3. Renderizar HTML para email o impresión
```php
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'http://localhost:5173/api/render-invoice.php',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($invoiceData),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json']
]);
$htmlContent = curl_exec($curl);
curl_close($curl);

// Usar el HTML en emails o para impresión
echo $htmlContent;
```

## Estructura de datos

La aplicación espera datos en el siguiente formato JSON:

```json
{
  "invoiceNumber": "250730538B",
  "month": "JULIO",
  "year": "2025",
  "totalAmount": 258200,
  "customer": {
    "name": "ING IMPORTAIN S.A.S",
    "address": "CARRERA CAFETERIA UNICA MARCA",
    "referenceCode": "300537"
  },
  "services": [
    {
      "description": "Cargo Fijo Acueducto",
      "quantity": 1,
      "unitValue": 18574.25,
      "subtotal": 24963.19
    }
  ]
}
```

## Desarrollo

```bash
npm run dev    # Iniciar servidor de desarrollo
npm run build  # Construir para producción
```