import { useState, useEffect } from 'react';
import { InvoiceData } from '../types/Invoice';
import { fetchInvoiceData } from '../api/invoiceAPI';

export const useInvoice = (invoiceId?: string) => {
  const [invoice, setInvoice] = useState<InvoiceData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (invoiceId) {
      loadInvoice(invoiceId);
    } else {
      setLoading(false);
    }
  }, [invoiceId]);

  const loadInvoice = async (id: string) => {
    try {
      setLoading(true);
      const data = await fetchInvoiceData(id);
      setInvoice(data);
      setError(null);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Error desconocido');
    } finally {
      setLoading(false);
    }
  };

  return {
    invoice,
    loading,
    error,
    loadInvoice,
    setInvoice
  };
};