import React from 'react';
import { Droplets } from 'lucide-react';

interface InvoiceFooterProps {
  invoiceNumber: string;
  month: string;
  year: string;
  subscriberCode: string;
  totalAmount: number;
}

export const InvoiceFooter: React.FC<InvoiceFooterProps> = ({ 
  invoiceNumber, 
  month, 
  year, 
  subscriberCode, 
  totalAmount 
}) => {
  return (
    <div className="mt-8 border border-gray-400 bg-white">
      <div className="p-4">
        <p className="text-center text-xs text-gray-600 mb-4 font-bold">
          DESPRENDIBLE PARA EL CLIENTE
        </p>
        
        <div className="grid grid-cols-3 gap-4 mb-4">
          <div>
            <h4 className="text-xs font-bold">FACTURA DEL MES:</h4>
            <p className="text-xs">{month} DE {year}</p>
            <p className="text-xs font-bold">FECHA DE CORTE:</p>
            <p className="text-xs">26-JUL-2025</p>
            <p className="text-xs">CONSUMO DEL:</p>
            <p className="text-xs">AES CORPORATION S.A.S</p>
          </div>
          
          <div className="text-center">
            <p className="text-xs">Código del Suscriptor</p>
            <p className="text-sm font-bold">{subscriberCode}</p>
            <div className="flex items-center justify-center mt-2">
              <div className="bg-blue-800 p-2 rounded-full mr-2">
                <Droplets className="w-4 h-4 text-white" />
              </div>
              <div>
                <p className="text-xs font-bold">ACUEDUCTO ASOMIELRODAS</p>
                <p className="text-xs">ENVIADO - ANTIOQUIA</p>
              </div>
            </div>
          </div>
          
          <div className="text-right">
            <p className="text-xs">SALDO A PAGAR</p>
            <p className="text-2xl font-bold text-green-600">${totalAmount.toLocaleString()}</p>
            <p className="text-xs">NIT: 900-548-77-7</p>
          </div>
        </div>

        <div className="grid grid-cols-2 gap-8 mb-4">
          <div className="text-center">
            <div className="bg-black h-12 flex items-center justify-center mb-2">
              <div className="flex space-x-1">
                {[...Array(30)].map((_, i) => (
                  <div key={i} className={`w-1 bg-white ${i % 3 === 0 ? 'h-8' : 'h-6'}`}></div>
                ))}
              </div>
            </div>
            <p className="text-xs">{invoiceNumber}</p>
          </div>
          
          <div className="text-center">
            <div className="bg-black h-12 flex items-center justify-center mb-2">
              <div className="flex space-x-1">
                {[...Array(30)].map((_, i) => (
                  <div key={i} className={`w-1 bg-white ${i % 4 === 0 ? 'h-8' : 'h-5'}`}></div>
                ))}
              </div>
            </div>
            <p className="text-xs">ACUEDUCTO ASOMIELRODAS</p>
          </div>
        </div>

        <div className="border-t border-gray-400 pt-2">
          <p className="text-xs text-gray-600 text-center mb-2">
            <strong>RECOMENDACIONES PARA EL BANCO</strong>
          </p>
          <p className="text-xs text-gray-500 leading-tight">
            LA FACTURA PRESENTA NITRITOS EJECUTIVOS DE VENCIDO DEL ARTICULO 140 DE LEY 142 DE 1994 MODIFICADO POR EL ARTICULO 19 DE LA LEY 689 DE 2001
            DE CONFORMIDAD CON EL DECRETO 2190 DE 1995, la Firma mandataria que aparenta a continuación, tiene validez para todos los efectos legales.
          </p>
          <p className="text-xs text-gray-500">
            SERGIO MESA &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Representante Legal Acueducto Multiveredal de Miel Santa Engracia
          </p>
        </div>
      </div>
    </div>
  );
};