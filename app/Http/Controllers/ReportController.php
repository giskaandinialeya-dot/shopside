<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        try {
            $query = CreditTransaction::with(['customer', 'product']);

            // Apply date range filter if provided
            if ($request->filled('start_date')) {
                $query->where('transaction_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->where('transaction_date', '<=', $request->end_date);
            }

            // Clone query for totals calculation before pagination
            $totalsQuery = clone $query;
            
            $transactions = $query->orderBy('transaction_date', 'desc')->paginate(10);

            // Calculate totals from the filtered query (not paginated)
            $totalAmount = $totalsQuery->sum('total_price');
            $totalDownPayment = $totalsQuery->sum('down_payment');
            $totalRemaining = $totalsQuery->sum('remaining_amount');

            return view('reports.sales', compact(
                'transactions',
                'totalAmount',
                'totalDownPayment',
                'totalRemaining'
            ));
        } catch (\Exception $e) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Gagal memuat laporan penjualan: ' . $e->getMessage());
        }
    }

    public function payments(Request $request)
    {
        try {
            $query = Payment::with(['creditTransaction.customer', 'installment']);

            // Apply date range filter if provided
            if ($request->filled('start_date')) {
                $query->where('payment_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->where('payment_date', '<=', $request->end_date);
            }

            // Clone query for totals calculation before pagination
            $totalsQuery = clone $query;
            
            $payments = $query->orderBy('payment_date', 'desc')->paginate(10);

            // Calculate total payments from the filtered query (not paginated)
            $totalPayments = $totalsQuery->sum('amount');

            return view('reports.payments', compact('payments', 'totalPayments'));
        } catch (\Exception $e) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Gagal memuat laporan pembayaran: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $type = $request->input('type', 'sales'); // sales or payments
            $format = $request->input('format', 'csv'); // csv or excel

            if ($type === 'sales') {
                return $this->exportSales($request, $format);
            } else {
                return $this->exportPayments($request, $format);
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal mengekspor laporan: ' . $e->getMessage());
        }
    }

    private function exportSales(Request $request, string $format)
    {
        try {
            $query = CreditTransaction::with(['customer', 'product']);

            if ($request->filled('start_date')) {
                $query->where('transaction_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->where('transaction_date', '<=', $request->end_date);
            }

            $transactions = $query->orderBy('transaction_date', 'desc')->get();

            // Generate CSV
            $filename = 'laporan_penjualan_' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($transactions) {
                $file = fopen('php://output', 'w');
                
                // Header row
                fputcsv($file, [
                    'Tanggal',
                    'Pelanggan',
                    'Produk',
                    'Jumlah',
                    'Total Harga',
                    'Uang Muka',
                    'Sisa Hutang',
                    'Status'
                ]);

                // Data rows
                foreach ($transactions as $transaction) {
                    fputcsv($file, [
                        $transaction->transaction_date,
                        $transaction->customer->name,
                        $transaction->product->name,
                        $transaction->quantity,
                        $transaction->total_price,
                        $transaction->down_payment,
                        $transaction->remaining_amount,
                        $transaction->status
                    ]);
                }

                fclose($file);
            };

            return Response::stream($callback, 200, $headers);
        } catch (\Exception $e) {
            throw $e; // Re-throw to be caught by parent method
        }
    }

    private function exportPayments(Request $request, string $format)
    {
        try {
            $query = Payment::with(['creditTransaction.customer', 'installment']);

            if ($request->filled('start_date')) {
                $query->where('payment_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->where('payment_date', '<=', $request->end_date);
            }

            $payments = $query->orderBy('payment_date', 'desc')->get();

            // Generate CSV
            $filename = 'laporan_pembayaran_' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($payments) {
                $file = fopen('php://output', 'w');
                
                // Header row
                fputcsv($file, [
                    'Tanggal Pembayaran',
                    'Pelanggan',
                    'Cicilan Ke',
                    'Jumlah',
                    'Catatan'
                ]);

                // Data rows
                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->payment_date,
                        $payment->creditTransaction->customer->name,
                        $payment->installment->installment_number,
                        $payment->amount,
                        $payment->notes ?? '-'
                    ]);
                }

                fclose($file);
            };

            return Response::stream($callback, 200, $headers);
        } catch (\Exception $e) {
            throw $e; // Re-throw to be caught by parent method
        }
    }
}
