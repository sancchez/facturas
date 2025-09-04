export interface ConsumptionData {
  month: string;
  consumption: number;
  reading: number;
  isEstimated?: boolean;
}

export interface ServiceItem {
  description: string;
  quantity: number;
  unitValue: number;
  unitCost: number;
  meters: string;
  subsidy: number;
  subtotal: number;
  balance: number;
}

export interface CustomerData {
  name: string;
  address: string;
  neighborhood: string;
  city: string;
  accountNumber: string;
  meterNumber: string;
  userType: string;
  stratum: string;
  referenceCode: string;
  subscriberCode: string;
}

export interface InvoiceData {
  invoiceNumber: string;
  month: string;
  year: string;
  issueDate: string;
  dueDate: string;
  totalAmount: number;
  customer: CustomerData;
  consumption: ConsumptionData[];
  services: ServiceItem[];
  currentReading: number;
  previousReading: number;
  consumedM3: number;
}