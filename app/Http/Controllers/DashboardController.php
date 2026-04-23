<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->clientDashboard($user);
    }

    private function adminDashboard()
    {
        // ✅ Basic Stats
        $totalInvoices = Invoice::count();
        $totalInvoiced = Invoice::sum('total');

        // ✅ FIX: Get paid from payments table
        $totalPaid = Payment::sum('amount');

        $outstandingAmount = $totalInvoiced - $totalPaid;

        // Subscription Stats
        $activeSubscriptions = \App\Models\Subscription::where('subscription_status', 'Active')->count();
        $expiringSubscriptions = \App\Models\Subscription::whereBetween('renewal_date', [now(), now()->addDays(7)])->count();
        $expiredSubscriptions = \App\Models\Subscription::where('renewal_date', '<', now())->count();

        // Monthly Profit
        $monthlyProfit = \App\Models\Subscription::whereMonth('payment_date', now()->month)
                            ->whereYear('payment_date', now()->year)
                            ->sum('profit');

        $activePaid = Invoice::where('status', 'paid')->count();
        $activeUnpaid = Invoice::where('status', '!=', 'paid')->count();

        $recentInvoices = Invoice::with(['client', 'company'])->latest()->take(5)->get();
        $recentPayments = Payment::with('invoice.client')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalInvoices',
            'totalPaid',
            'outstandingAmount',
            'recentInvoices',
            'activeSubscriptions',
            'expiringSubscriptions',
            'expiredSubscriptions',
            'monthlyProfit',
            'activePaid',
            'activeUnpaid',
            'recentPayments'
        ));
    }

    private function clientDashboard($user)
    {
        $clients = $user->clients;

        if ($clients->isEmpty()) {
            return view('dashboard.client_empty');
        }

        $clientIds = $clients->pluck('id');
        $invoicesQuery = Invoice::whereIn('client_id', $clientIds);

        // ✅ Get all invoice IDs
        $invoiceIds = (clone $invoicesQuery)->pluck('id');

        // ✅ Total Paid (from payments table)
        $totalPaid = Payment::whereIn('invoice_id', $invoiceIds)->sum('amount');

        // ✅ Total Invoiced
        $totalInvoiced = (clone $invoicesQuery)->sum('total');

        $stats = [
            'total_due' => $totalInvoiced - $totalPaid,
            'pending_count' => (clone $invoicesQuery)->where('status', '!=', 'paid')->count(),

            // ✅ FIXED
            'paid_count' => $totalPaid,
        ];

        $invoices = $invoicesQuery->latest()->paginate(10);
        $client = $clients->first();

        return view('dashboard.client', compact('client', 'clients', 'stats', 'invoices'));
    }
}
