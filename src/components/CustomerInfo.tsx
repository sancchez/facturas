import React from 'react';
import { CustomerData } from '../types/Invoice';

interface CustomerInfoProps {
  customer: CustomerData;
}

export const CustomerInfo: React.FC<CustomerInfoProps> = ({ customer }) => {
  return (
    <div className="border border-gray-400 bg-white mt-4">
      <div className="grid grid-cols-2 border-b border-gray-400">
        <div className="p-3 border-r border-gray-400">
          <h3 className="text-sm font-bold text-blue-800 mb-2">Datos del usuario</h3>
          <p className="text-sm"><strong>ING IMPORTAIN S.A.S</strong></p>
          <p className="text-xs text-gray-600">RURAL</p>
          <div className="mt-3 text-xs">
            <p><strong>Dirección:</strong> {customer.address}</p>
            <p><strong>Barrio:</strong> {customer.neighborhood}</p>
          </div>
        </div>
        <div className="p-3">
          <h3 className="text-sm font-bold text-blue-800 mb-2">Datos del medidor</h3>
          <div className="text-xs space-y-1">
            <p><strong>Uso y Estrato:</strong> Comercial CATEGORIA UNICA MARCA</p>
            <p><strong>Medidor:</strong> {customer.meterNumber}</p>
            <p><strong>TELEFONO:</strong> 1033 Comercial RIVAL 3001-6710</p>
          </div>
        </div>
      </div>
    </div>
  );
};