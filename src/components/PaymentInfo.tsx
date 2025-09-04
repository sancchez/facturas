import React from 'react';

interface PaymentInfoProps {
  amount: number;
  dueDate: string;
}

export const PaymentInfo: React.FC<PaymentInfoProps> = ({ amount, dueDate }) => {
  return (
    <div className="mt-8 border border-gray-400 bg-white">
      <div className="grid grid-cols-2">
        <div className="p-4 border-r border-gray-400">
          <h3 className="text-sm font-bold text-blue-800 mb-3">ÚLTIMO PAGO REALIZADO</h3>
          <div className="space-y-2 text-xs">
            <div className="flex justify-between">
              <span>Fecha:</span>
              <span className="font-bold">25-JUN-2025</span>
            </div>
            <div className="flex justify-between">
              <span>Valor:</span>
              <span className="font-bold">$310,800</span>
            </div>
          </div>
        </div>
        <div className="p-4">
          <h3 className="text-sm font-bold text-blue-800 mb-3">OBSERVACIONES Y ACLARACIONES:</h3>
          <p className="text-xs text-gray-700">
            TRANSFERIR O CONSIGNAR A BANCOLOMBIA CUENTA AHORROS 019 740 486 51
          </p>
          <p className="text-xs text-gray-700">
            SE DEBE REPORTAR SIEMPRE PRENDE EL PAGO AL WHATSAPP 301 358 51 84
          </p>
        </div>
      </div>
    </div>
  );
};