import React from 'react';
import { ConsumptionData } from '../types/Invoice';

interface ConsumptionChartProps {
  data: ConsumptionData[];
  currentReading: number;
  previousReading: number;
  consumedM3: number;
}

export const ConsumptionChart: React.FC<ConsumptionChartProps> = ({ 
  data, 
  currentReading, 
  previousReading, 
  consumedM3 
}) => {
  const maxConsumption = Math.max(...data.map(d => d.consumption));

  return (
    <div className="border border-gray-400 bg-white">
      <div className="grid grid-cols-2">
        <div className="p-4 border-r border-gray-400">
          <div className="grid grid-cols-3 gap-4 text-xs">
            <div>
              <p className="font-bold text-blue-800">LECTURA ACTUAL:</p>
              <p className="text-2xl font-bold">{currentReading}</p>
            </div>
            <div>
              <p className="font-bold text-blue-800">LECTURA ANTERIOR:</p>
              <p className="text-2xl font-bold">{previousReading}</p>
            </div>
            <div>
              <p className="font-bold text-blue-800">Datos de Consumo</p>
              <p className="text-sm">M3 Consumidos: <span className="font-bold">{consumedM3} m3</span></p>
              <p className="text-xs">Estado de Lectura: <span className="text-green-600">Lectura Correcta</span></p>
            </div>
          </div>
          
          <div className="mt-4">
            <div className="flex justify-between items-end h-32 space-x-1">
              {data.map((item, index) => (
                <div key={index} className="flex flex-col items-center">
                  <div 
                    className={`w-8 ${item.isEstimated ? 'bg-blue-400' : 'bg-blue-600'} rounded-t transition-all hover:opacity-80`}
                    style={{ height: `${(item.consumption / maxConsumption) * 100}%`, minHeight: '10px' }}
                  ></div>
                  <span className="text-xs mt-1 transform -rotate-45 origin-top-left">{item.month}</span>
                </div>
              ))}
            </div>
            <div className="flex justify-between text-xs mt-2">
              <span>0</span>
              <span>25</span>
              <span>35</span>
              <span>50</span>
              <span>75</span>
              <span>100</span>
            </div>
          </div>
        </div>

        <div className="p-4 flex items-center justify-center">
          <div className="text-center">
            <div className="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center mb-2">
              <span className="text-white text-xl font-bold">{consumedM3}</span>
            </div>
            <p className="text-xs text-gray-600">Promedio m3</p>
            <div className="flex space-x-4 mt-2">
              <div className="text-center">
                <div className="w-12 h-12 bg-blue-400 rounded"></div>
                <span className="text-xs">Consumo M3</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};