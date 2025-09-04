import React from 'react';
import { Droplets } from 'lucide-react';
import { InvoiceData } from '../types/Invoice';

interface InvoiceHeaderProps {
  invoice: InvoiceData;
}

export const InvoiceHeader: React.FC<InvoiceHeaderProps> = ({ invoice }) => {
  return (
    <div className="border-2 border-blue-800 bg-gradient-to-r from-blue-50 to-white p-4">
      <div className="flex justify-between items-start">
        <div className="flex items-center space-x-4">
          <div className="bg-blue-800 p-3 rounded-full">
            <Droplets className="w-8 h-8 text-white" />
          </div>
          <div>
            <h1 className="text-xl font-bold text-blue-800">ACUEDUCTO ASOMIELRODAS</h1>
            <p className="text-sm text-gray-600">ENVIADO - ANTIOQUIA</p>
            <p className="text-xs text-gray-500">Email: asomielrodas@gmail.com</p>
            <div className="text-xs text-gray-500 mt-1">
              <p>NIT: 900-548-77-7 Tel: 604-6985-3055911k</p>
              <p>FECHA: {invoice.issueDate}</p>
            </div>
          </div>
        </div>
        
        <div className="text-center">
          <div className="bg-gray-100 p-3 rounded border">
            <p className="text-xs text-gray-600">Vigencia SUPERSERIVICIOS</p>
            <p className="text-xs text-gray-600">PUBLICO DOMICILIARIO</p>
            <p className="text-xs text-gray-600">Referencia para Pago</p>
            <div className="bg-blue-800 text-white text-center py-1 px-3 rounded mt-1">
              <span className="text-lg font-bold">{invoice.customer.referenceCode}</span>
            </div>
            <div className="text-xs text-gray-500 mt-1">
              <p>Código del Suscriptor</p>
              <p className="font-bold">{invoice.customer.subscriberCode}</p>
            </div>
          </div>
        </div>

        <div className="text-right">
          <div className="border-2 border-red-500 p-3 rounded">
            <p className="text-xs text-red-600 font-bold">FACTURA DEL MES:</p>
            <p className="text-xs text-red-600 font-bold">FACTURA DE SERVICIOS PUBLICOS:</p>
            <p className="text-sm font-bold">{invoice.month} DE {invoice.year}</p>
            <p className="text-sm font-bold text-red-600">{invoice.invoiceNumber}</p>
          </div>
          <div className="mt-3 text-right bg-green-100 p-3 rounded border-2 border-green-500">
            <p className="text-sm font-bold text-green-800">SALDO A PAGAR:</p>
            <p className="text-3xl font-bold text-green-600">${invoice.totalAmount.toLocaleString()}</p>
            <p className="text-xs text-gray-600">Suspensión del servicio ante mora superior a 3 facturas</p>
            <p className="text-xs text-gray-600">Fecha de Pago Oportuno: {invoice.dueDate}</p>
          </div>
        </div>
      </div>
    </div>
  );
};