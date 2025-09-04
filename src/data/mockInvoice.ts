import { InvoiceData } from '../types/Invoice';

export const mockInvoiceData: InvoiceData = {
  invoiceNumber: "250730538B",
  month: "JULIO",
  year: "2025",
  issueDate: "28-JUL-2025",
  dueDate: "15-AUG-2025",
  totalAmount: 258200,
  customer: {
    name: "ING IMPORTAIN S.A.S",
    address: "CARRERA CAFETERIA UNICA MARCA",
    neighborhood: "RURAL",
    city: "ENVIADO - ANTIOQUIA",
    accountNumber: "3001-6710",
    meterNumber: "1033",
    userType: "Comercial",
    stratum: "UNICA",
    referenceCode: "300537",
    subscriberCode: "3001-6710-3005-37"
  },
  consumption: [
    { month: "Ene", consumption: 30, reading: 1205 },
    { month: "Feb", consumption: 35, reading: 1240 },
    { month: "Mar", consumption: 25, reading: 1265 },
    { month: "Abr", consumption: 40, reading: 1305 },
    { month: "May", consumption: 32, reading: 1337 },
    { month: "Jun", consumption: 38, reading: 1375 },
    { month: "Jul", consumption: 42, reading: 1417 }
  ],
  services: [
    {
      description: "Cargo Fijo Acueducto",
      quantity: 1,
      unitValue: 18574.25,
      unitCost: 18574.25,
      meters: "",
      subsidy: 6207.13,
      subtotal: 24963.19,
      balance: 72309.28
    },
    {
      description: "Consumo Acueducto Básico",
      quantity: 13,
      unitValue: 3703.04,
      unitCost: 48139.52,
      meters: "M3",
      subsidy: 24069.76,
      subtotal: 72209.28,
      balance: 0
    },
    {
      description: "Consumo Acueducto Complementario",
      quantity: 13,
      unitValue: 5703.04,
      unitCost: 74139.52,
      meters: "M3",
      subsidy: 24069.76,
      subtotal: 72209.28,
      balance: 98327.56
    },
    {
      description: "Consumo Acueducto Suntuario",
      quantity: 16,
      unitValue: 7703.04,
      unitCost: 123248.64,
      meters: "M3",
      subsidy: 29604.32,
      subtotal: 98872.56,
      balance: 0
    },
    {
      description: "Ajustes a la Cartera",
      quantity: 1,
      unitValue: 47.09,
      unitCost: 47.09,
      meters: "",
      subsidy: 0,
      subtotal: 47.09,
      balance: 0
    },
    {
      description: "Subsidio Otros",
      quantity: 1,
      unitValue: 0,
      unitCost: 0,
      meters: "",
      subsidy: 47.09,
      subtotal: 47.09,
      balance: 0
    }
  ],
  currentReading: 1417,
  previousReading: 1375,
  consumedM3: 42
};