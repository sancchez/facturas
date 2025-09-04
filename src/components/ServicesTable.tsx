import React from 'react';
import { ServiceItem } from '../types/Invoice';

interface ServicesTableProps {
  services: ServiceItem[];
  total: number;
}

export const ServicesTable: React.FC<ServicesTableProps> = ({ services, total }) => {
  return (
    <div className="border border-gray-400 bg-white mt-4">
      <table className="w-full text-xs">
        <thead>
          <tr className="bg-blue-800 text-white">
            <th className="border border-gray-300 p-2 text-left">DESCRIPCIÓN</th>
            <th className="border border-gray-300 p-2">CANT.</th>
            <th className="border border-gray-300 p-2">VALOR UNITARIO</th>
            <th className="border border-gray-300 p-2">COSTO</th>
            <th className="border border-gray-300 p-2">METROS</th>
            <th className="border border-gray-300 p-2">Subsidio</th>
            <th className="border border-gray-300 p-2">SUBTOTAL</th>
            <th className="border border-gray-300 p-2">SALDO</th>
          </tr>
        </thead>
        <tbody>
          {services.map((service, index) => (
            <tr key={index} className="hover:bg-gray-50">
              <td className="border border-gray-300 p-2">{service.description}</td>
              <td className="border border-gray-300 p-2 text-center">{service.quantity}</td>
              <td className="border border-gray-300 p-2 text-right">${service.unitValue.toLocaleString()}</td>
              <td className="border border-gray-300 p-2 text-right">${service.unitCost.toLocaleString()}</td>
              <td className="border border-gray-300 p-2 text-center">{service.meters}</td>
              <td className="border border-gray-300 p-2 text-right">${service.subsidy.toLocaleString()}</td>
              <td className="border border-gray-300 p-2 text-right">${service.subtotal.toLocaleString()}</td>
              <td className="border border-gray-300 p-2 text-right">${service.balance.toLocaleString()}</td>
            </tr>
          ))}
          <tr className="bg-gray-200 border-2 border-gray-600">
            <td colSpan={6} className="border border-gray-300 p-2 text-center font-bold">
              TOTAL FACTURA LIQUIDACION MES
            </td>
            <td colSpan={2} className="border border-gray-300 p-2 text-right font-bold text-lg">
              ${total.toLocaleString()}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  );
};