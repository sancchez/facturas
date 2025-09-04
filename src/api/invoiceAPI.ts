import { InvoiceData } from '../types/Invoice';

// Esta función simula una llamada API que recibiría datos desde PHP
export const fetchInvoiceData = async (invoiceId: string): Promise<InvoiceData> => {
  // En tu implementación real, esto haría una llamada a tu backend PHP
  // Por ejemplo: const response = await fetch(`/api/invoice.php?id=${invoiceId}`);
  
  const response = await fetch(`/api/invoice/${invoiceId}`);
  if (!response.ok) {
    throw new Error('Error al obtener datos de la factura');
  }
  return response.json();
};

// Función para generar PDF desde PHP
export const generateInvoicePDF = async (invoiceData: InvoiceData): Promise<Blob> => {
  const response = await fetch('/api/generate-pdf.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(invoiceData),
  });
  
  if (!response.ok) {
    throw new Error('Error al generar PDF');
  }
  
  return response.blob();
};

// Función para obtener HTML renderizado para usar en PHP
export const getInvoiceHTML = async (invoiceData: InvoiceData): Promise<string> => {
  const response = await fetch('/api/render-invoice.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(invoiceData),
  });
  
  if (!response.ok) {
    throw new Error('Error al renderizar factura');
  }
  
  return response.text();
};