import React from 'react';
import { InvoiceHeader } from './InvoiceHeader';
import { CustomerInfo } from './CustomerInfo';
import { ConsumptionChart } from './ConsumptionChart';
import { ServicesTable } from './ServicesTable';
import { PaymentInfo } from './PaymentInfo';
import { InvoiceFooter } from './InvoiceFooter';
import { InvoiceData } from '../types/Invoice';

interface InvoiceTemplateProps {
  invoice: InvoiceData;
}

export const InvoiceTemplate: React.FC<InvoiceTemplateProps> = ({ invoice }) => {
  return (
    <div className="max-w-4xl mx-auto bg-white shadow-2xl rounded-lg overflow-hidden">
      <div className="p-6 space-y-4">
        <InvoiceHeader invoice={invoice} />
        <CustomerInfo customer={invoice.customer} />
        <ConsumptionChart 
          data={invoice.consumption}
          currentReading={invoice.currentReading}
          previousReading={invoice.previousReading}
          consumedM3={invoice.consumedM3}
        />
        <ServicesTable 
          services={invoice.services}
          total={invoice.totalAmount}
        />
        <PaymentInfo 
          amount={invoice.totalAmount}
          dueDate={invoice.dueDate}
        />
        <InvoiceFooter 
          invoiceNumber={invoice.invoiceNumber}
          month={invoice.month}
          year={invoice.year}
          subscriberCode={invoice.customer.subscriberCode}
          totalAmount={invoice.totalAmount}
        />
      </div>
    </div>
  );
};