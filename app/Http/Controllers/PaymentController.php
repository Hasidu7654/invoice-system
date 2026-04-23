<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Invoice $invoice)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('payments.create', compact('invoice'));
    }

    public function store(Request $request, Invoice $invoice)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->outstanding_amount,
            'paid_at' => 'required|date',
            'method' => 'nullable|string',
            'reference' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        try {
            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'paid_at' => $validated['paid_at'],
                'method' => $validated['method'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Payment recorded successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error recording payment: ' . $e->getMessage());
        }
    }

    public function edit(Payment $payment)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'required|date',
            'method' => 'nullable|string',
            'reference' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        try {
            $payment->update($validated);

            return redirect()->route('invoices.show', $payment->invoice)
                ->with('success', 'Payment updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error updating payment: ' . $e->getMessage());
        }
    }

    public function destroy(Payment $payment)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $invoice = $payment->invoice;
        $payment->delete();

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Payment deleted successfully.');
    }
}
