<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Company;
use App\Models\Client;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
             return redirect()->route('dashboard');
        }

        $query = Invoice::with(['company', 'client', 'items', 'payments', 'createdBy']);

        $invoices = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Company::all();
        $clients = Client::all();
        
        return view('invoices.create', compact('companies', 'clients'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $request) {
                $company = Company::lockForUpdate()->find($validated['company_id']);
                $company->incrementInvoiceNumber();
                $company->save();

                $invoice = Invoice::create([
                    'invoice_number' => $company->generateNextInvoiceNumber(),
                    'company_id' => $validated['company_id'],
                    'client_id' => $validated['client_id'],
                    'issue_date' => $validated['issue_date'],
                    'due_date' => $validated['due_date'],
                    'Project_Name' => $validated['Project_Name'] ?? null,
                    'currency' => $validated['currency'],
                    'notes' => $validated['notes'] ?? null,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                foreach ($validated['items'] as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'Item' => $item['Item'],
                        'description' => $item['description'] ?? null,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                    ]);
                }

                $invoice->calculateTotals()->save();
            });

            return redirect()->route('invoices.index')
                ->with('success', 'Invoice created successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error creating invoice: ' . $e->getMessage());
        }
    }

    public function show(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            $userClientIds = auth()->user()->clients->pluck('id')->toArray();
            if (!in_array($invoice->client_id, $userClientIds)) {
                abort(403, 'Unauthorized action.');
            }
        }
        
        $invoice->load(['company', 'client', 'items', 'payments', 'createdBy', 'updatedBy']);
        
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($invoice->is_locked) {
            return back()->with('error', 'This invoice is locked and cannot be edited.');
        }

        $invoice->load('items');
        $companies = Company::all();
        $clients = Client::all();
        
        return view('invoices.edit', compact('invoice', 'companies', 'clients'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($invoice->is_locked) {
            return back()->with('error', 'This invoice is locked and cannot be edited.');
        }

        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $invoice, $request) {
                $invoice->update([
                    'client_id' => $validated['client_id'],
                    'issue_date' => $validated['issue_date'],
                    'due_date' => $validated['due_date'],
                    'Project_Name' => $validated['Project_Name'] ?? null,
                    'currency' => $validated['currency'],
                    'notes' => $validated['notes'] ?? null,
                    'tax' => $validated['tax'],
                    'discount' => $validated['discount'],
                    'updated_by' => auth()->id(),
                ]);

                $invoice->items()->delete();
                foreach ($validated['items'] as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'Item' => $item['Item'],
                        'description' => $item['description'] ?? null,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                    ]);
                }

                $invoice->calculateTotals()->save();
            });

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Invoice updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error updating invoice: ' . $e->getMessage());
        }
    }

    public function duplicate(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $invoice->load('items');
        $companies = Company::all();
        $clients = Client::all();
        
        return view('invoices.duplicate', compact('invoice', 'companies', 'clients'));
    }

    public function storeDuplicate(Request $request, Invoice $originalInvoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
        ]);

        try {
            DB::transaction(function () use ($validated, $originalInvoice) {
                $company = Company::lockForUpdate()->find($validated['company_id']);
                $company->incrementInvoiceNumber();
                $company->save();

                $newInvoice = Invoice::create([
                    'invoice_number' => $company->generateNextInvoiceNumber(),
                    'company_id' => $validated['company_id'],
                    'client_id' => $validated['client_id'],
                    'issue_date' => $validated['issue_date'],
                    'due_date' => $validated['due_date'],
                    'Project_Name' => $originalInvoice->Project_Name,
                    'currency' => $originalInvoice->currency,
                    'tax' => $originalInvoice->tax,
                    'discount' => $originalInvoice->discount,
                    'notes' => ($originalInvoice->notes ? $originalInvoice->notes . ' (copy)' : '(copy)'),
                    'status' => 'draft',
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                foreach ($originalInvoice->items as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $newInvoice->id,
                        'Item' => $item->Item,
                        'description' => $item->description,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                    ]);
                }

                $newInvoice->calculateTotals()->save();
            });

            return redirect()->route('invoices.index')
                ->with('success', 'Invoice duplicated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error duplicating invoice: ' . $e->getMessage());
        }
    }

    public function download(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            $userClientIds = auth()->user()->clients->pluck('id')->toArray();
            if (!in_array($invoice->client_id, $userClientIds)) {
                abort(403, 'Unauthorized action.');
            }
        }

        if (!$invoice->pdf_path || !Storage::disk('public')->exists($invoice->pdf_path)) {
            // Auto-generate if missing
            return $this->generatePdf($invoice);
        }

        return Storage::disk('public')->download($invoice->pdf_path);
    }



    public function generatePdf(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            $userClientIds = auth()->user()->clients->pluck('id')->toArray();
            if (!in_array($invoice->client_id, $userClientIds)) {
                abort(403, 'Unauthorized action.');
            }
        }

        $invoice->load(['company', 'client', 'items', 'payments']);
        
        $templateName = 'invoices.templates.company_' . $invoice->company_id;
        $view = view()->exists($templateName) ? $templateName : 'invoices.pdf';
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, compact('invoice'));
        $path = 'invoices/' . $invoice->invoice_number . '.pdf';
        
        Storage::disk('public')->put($path, $pdf->output());
        $invoice->update(['pdf_path' => $path]);
        
        return Storage::disk('public')->download($path);
    }

    public function toggleLock(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $invoice->update(['is_locked' => !$invoice->is_locked]);
        
        $status = $invoice->is_locked ? 'locked' : 'unlocked';
        return back()->with('success', "Invoice {$status} successfully.");
    }

    public function destroy(Invoice $invoice)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($invoice->is_locked) {
            return back()->with('error', 'Cannot delete a locked invoice.');
        }

        $invoice->delete();
        
        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}
