import React, { useState } from 'react';
import { InvoiceTemplate } from './components/InvoiceTemplate';
import { mockInvoiceData } from './data/mockInvoice';
import { useInvoice } from './hooks/useInvoice';
import { InvoiceData } from './types/Invoice';

function App() {
  const [currentInvoice, setCurrentInvoice] = useState<InvoiceData>(mockInvoiceData);
  const [invoiceId, setInvoiceId] = useState<string>('');
  const { invoice, loading, error, loadInvoice } = useInvoice();

  const handleLoadInvoice = (e: React.FormEvent) => {
    e.preventDefault();
    if (invoiceId) {
      loadInvoice(invoiceId);
    }
  };

  const displayInvoice = invoice || currentInvoice;

  return (
    <div className="min-h-screen bg-gray-100 py-8">
      <div className="container mx-auto px-4">
        <div className="mb-6 text-center">
          <h1 className="text-3xl font-bold text-blue-800 mb-2">Sistema de Facturación</h1>
          <p className="text-gray-600">Servicios Públicos Domiciliarios</p>
        </div>

        {/* Panel de control para PHP integration */}
        <div className="bg-white p-4 rounded-lg shadow mb-6">
          <h2 className="text-lg font-bold mb-3">Cargar Factura (Integración PHP)</h2>
          <form onSubmit={handleLoadInvoice} className="flex gap-4">
            <input
              type="text"
              placeholder="ID de Factura"
              value={invoiceId}
              onChange={(e) => setInvoiceId(e.target.value)}
              className="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <button
              type="submit"
              className="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
            >
              Cargar
            </button>
          </form>
          {loading && <p className="text-blue-600 mt-2">Cargando factura...</p>}
          {error && <p className="text-red-600 mt-2">Error: {error}</p>}
        </div>

        {/* Factura */}
        <InvoiceTemplate invoice={displayInvoice} />

        {/* Información para desarrolladores */}
        <div className="mt-8 bg-blue-50 p-4 rounded-lg">
          <h3 className="text-lg font-bold text-blue-800 mb-2">Integración con PHP</h3>
          <div className="text-sm text-gray-700 space-y-2">
            <p><strong>Endpoint para cargar datos:</strong> <code className="bg-gray-200 px-2 py-1 rounded">POST /api/invoice.php</code></p>
            <p><strong>Generar PDF:</strong> <code className="bg-gray-200 px-2 py-1 rounded">POST /api/generate-pdf.php</code></p>
            <p><strong>Obtener HTML:</strong> <code className="bg-gray-200 px-2 py-1 rounded">POST /api/render-invoice.php</code></p>
          </div>
        </div>
      </div>
    </div>
  );
}

export default App;