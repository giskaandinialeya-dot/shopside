<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\Customer;
use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Total penjualan (sum of all transaction total_price)
            $totalSales = CreditTransaction::sum('total_price');

            // Total piutang (sum of remaining_amount for active transactions)
            $totalDebt = CreditTransaction::where('status', 'active')->sum('remaining_amount');

            // Jumlah pelanggan aktif (customers with active transactions)
            $activeCustomers = Customer::whereHas('creditTransactions', function ($query) {
                $query->where('status', 'active');
            })->count();

            // Jumlah tunggakan (overdue installments)
            $overdueCount = Installment::where('status', '!=', 'paid')
                ->where('due_date', '<', now()->toDateString())
                ->count();

            // Recent transactions (last 10)
            $recentTransactions = CreditTransaction::with(['customer', 'product'])
                ->orderBy('transaction_date', 'desc')
                ->limit(10)
                ->get();

            // Monthly sales data for chart (last 6 months)
            $monthlySales = CreditTransaction::select(
                DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
                DB::raw('SUM(total_price) as total')
            )
                ->where('transaction_date', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            // Monthly payments data for chart
            $monthlyPayments = DB::table('payments')
                ->select(
                    DB::raw('DATE_FORMAT(payment_date, "%Y-%m") as month'),
                    DB::raw('SUM(amount) as total')
                )
                ->where('payment_date', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            return view('dashboard.index', compact(
                'totalSales',
                'totalDebt',
                'activeCustomers',
                'overdueCount',
                'recentTransactions',
                'monthlySales',
                'monthlyPayments'
            ));
        } catch (\Exception $e) {
            return view('dashboard.index', [
                'totalSales' => 0,
                'totalDebt' => 0,
                'activeCustomers' => 0,
                'overdueCount' => 0,
                'recentTransactions' => collect([]),
                'monthlySales' => collect([]),
                'monthlyPayments' => collect([])
            ])->with('error', 'Gagal memuat data dashboard: ' . $e->getMessage());
        }
    }
}
