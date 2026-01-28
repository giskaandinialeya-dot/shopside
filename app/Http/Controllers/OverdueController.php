<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OverdueController extends Controller
{
    /**
     * Display a listing of overdue installments.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            // Start with overdue installments query
            $query = Installment::with(['creditTransaction.customer', 'creditTransaction.product'])
                ->where('status', '!=', 'paid')
                ->where('due_date', '<', Carbon::today());

            // Filter by customer if provided
            if ($request->filled('customer_id')) {
                $query->whereHas('creditTransaction', function ($q) use ($request) {
                    $q->where('customer_id', $request->customer_id);
                });
            }

            // Get overdue installments with pagination
            $overdues = $query->orderBy('due_date', 'asc')->paginate(10);

            // Calculate days overdue for each installment and add as attribute
            $overdues->getCollection()->transform(function ($installment) {
                $installment->days_overdue = $installment->getDaysOverdue();
                return $installment;
            });

            // Get all customers for filter dropdown
            $customers = Customer::orderBy('name')->get();

            return view('overdues.index', compact('overdues', 'customers'));
        } catch (\Exception $e) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Gagal memuat data tunggakan: ' . $e->getMessage());
        }
    }
}

