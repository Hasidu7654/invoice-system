<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    protected $sheetsService;

    public function __construct(GoogleSheetsService $sheetsService)
    {
        $this->sheetsService = $sheetsService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = \App\Models\Subscription::query();

        // 1. Filtering Logic (Database level)
        if ($search) {
             // Search in dedicated columns
            $query->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%")
                  ->orWhere('domain_name', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%")
                  ->orWhere('notification_status', 'like', "%{$search}%");
            });
        }

        // 2. Client-specific filtering
        if (!auth()->user()->isAdmin()) {
            $query->where('email', auth()->user()->email);
        }

        $subscriptions = $query->orderBy('row_index')->paginate(10)->withQueryString();

        return view('subscriptions.index', [
            'data' => $subscriptions,
            'search' => $search,
            'headers' => [], // Not used in view anymore but kept to avoid undefined var if older view used
            'last_synced' => \App\Models\Subscription::max('synced_at')
        ]);
    }

    public function sync()
    {
        $spreadsheetId = config('services.google.spreadsheet_id', '1baLlKrZOtuyXKvjQMycsINwUdWvwVlB3mwFjJZRTHec');
        $range = config('services.google.spreadsheet_range', 'Sheet1!A1:Z1000');

        try {
            $headers = $this->sheetsService->syncToDatabase($spreadsheetId, $range);
            return back()->with('success', 'Database synchronized with Google Sheets successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    public function edit(\App\Models\Subscription $subscription)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        $clients = \App\Models\Client::with('user')->get();
        $servicesConfig = config('subscription_services');
        // Retrieve current client if possible
        $currentClient = \App\Models\Client::where('email', $subscription->email)->first();
        
        return view('subscriptions.edit', compact('subscription', 'clients', 'servicesConfig', 'currentClient'));
    }

    public function update(Request $request, \App\Models\Subscription $subscription)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_number' => 'required|string',
            'domain_name' => 'nullable|string',
            'service_type' => 'required|string',
            'subscription_status' => 'required|string',
            'start_date' => 'required|date',
            'renewal_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'payment_method' => 'nullable|string',
            'paid_amount' => 'nullable|numeric',
            'profit' => 'nullable|numeric',
            'billing_cycle' => 'required|string',
        ]);

        $client = \App\Models\Client::find($validated['client_id']);

        try {
            // 1. Update Local Database First (Primary Source of Truth)
            $subscription->fill([
                'email' => $client->email,
                'business_name' => $client->business_name ?? $client->name,
                'invoice_number' => $validated['invoice_number'],
                'domain_name' => $validated['domain_name'],
                'service_type' => $validated['service_type'],
                'subscription_status' => $validated['subscription_status'],
                'start_date' => $validated['start_date'],
                'renewal_date' => $validated['renewal_date'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $validated['paid_amount'] ?? 0,
                // Calculate fee if logic exists, otherwise assume input or recalc
                'fee_amount' => $validated['fee_amount'] ?? 0, 
                'profit' => $validated['profit'] ?? 0,
                'billing_cycle' => $validated['billing_cycle'],
                'synced_at' => now(),
            ]);
            $subscription->save();

            // 2. Backup to Google Sheet (Best Effort)
            try {
                $spreadsheetId = config('services.google.spreadsheet_id');
                // We need to construct the row based on known headers or a fixed map. 
                // For now, we reuse the dynamic header logic but strictly as a push using the local data.
                
                $headers = $this->sheetsService->getSheetData($spreadsheetId, 'Sheet1!1:1')[0] ?? [];
                if (!empty($headers) && $subscription->row_index) {
                     $updatedRow = $this->mapSubscriptionToRow($subscription, $headers); // Helper function
                     
                     // Calculate Range
                     $rowNumber = $subscription->row_index;
                     $lastColIndex = count($headers) - 1;
                     $lastColLetter = '';
                     $temp = $lastColIndex;
                     while ($temp >= 0) {
                          $lastColLetter = chr(($temp % 26) + 65) . $lastColLetter;
                          $temp = floor($temp / 26) - 1;
                     }
                     $range = "Sheet1!A{$rowNumber}:{$lastColLetter}{$rowNumber}";
                     
                     $this->sheetsService->updateRow($spreadsheetId, $range, $updatedRow);
                     Log::info("Google Sheet backup updated for subscription {$subscription->id}");
                }
            } catch (\Exception $e) {
                // Log but don't fail the request
                Log::error('Google Sheet Backup Failed (Update): ' . $e->getMessage());
                session()->flash('warning', 'Saved locally, but Google Sheet backup failed.');
            }

            return redirect()->route('subscriptions.index')->with('success', 'Subscription updated successfully.');

        } catch (\Exception $e) {
            Log::error('Update Subscription Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update subscription: ' . $e->getMessage());
        }
    }

    public function notify(\App\Models\Subscription $subscription)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        
        // Pseudo logic for notification
        $subscription->notification_status = 'Sent';
        $subscription->save();
        
        // Ideally update Sheet too, but skipping for speed unless critical
        // Let's quick update sheet 'status' column if we can find it
        // ... (Skipping complex sheet update for single cell for now to avoid complexity)
        
        return back()->with('success', 'Notification marked as sent for ' . $subscription->email);
    }

    public function destroy(\App\Models\Subscription $subscription)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $spreadsheetId = config('services.google.spreadsheet_id');
        
        try {
            // 1. Delete Row in Sheet
            $this->sheetsService->deleteRow($spreadsheetId, $subscription->row_index);

            // 2. Sync Local DB (Critical to re-align row indices of subsequent rows)
            // Deleting row X shifts X+1 to X. 
            // The simplest way to ensure consistency is to re-sync.
            $this->sheetsService->syncToDatabase($spreadsheetId, config('services.google.spreadsheet_range'));

            return back()->with('success', 'Subscription deleted successfully.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Delete Subscription Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete subscription: ' . $e->getMessage());
        }
    }
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        $clients = \App\Models\Client::with('user')->get();
        $servicesConfig = config('subscription_services');
        return view('subscriptions.create', compact('clients', 'servicesConfig'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_number' => 'required|string',
            'domain_name' => 'nullable|string',
            'service_type' => 'required|string',
            'subscription_status' => 'required|string',
            'start_date' => 'required|date',
            'renewal_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'payment_method' => 'nullable|string',
            'paid_amount' => 'nullable|numeric',
            'fee_amount' => 'nullable|numeric',
            'profit' => 'nullable|numeric',
            'billing_cycle' => 'required|string',
        ]);

        $client = \App\Models\Client::find($validated['client_id']);

        try {
            DB::transaction(function () use ($validated, $client) {
                // 1. Generate Invoice Number & Create Real Invoice
                $invoiceNumber = $validated['invoice_number'];
                
                // Ensure we respect the company counter (if auto-generated)
                if ($client->company) {
                    $client->company->incrementInvoiceNumber();
                    $client->company->save(); // Persist the increment
                    
                    // Use the generated number if it wasn't manually overridden or if we match logic
                    // For now, assuming UI logic passed the 'expected' next number, but let's double check strictness:
                    // ideally we rely on backend generation to be safe, but since UI shows it, we keep it consistent.
                    $invoiceNumber = $client->company->generateNextInvoiceNumber(); 
                }

                // Create the Invoice Record
                $invoice = \App\Models\Invoice::create([
                    'invoice_number' => $invoiceNumber,
                    'company_id' => $client->company->id ?? 1, // Fallback to default company
                    'client_id' => $client->id,
                    'issue_date' => $validated['start_date'],
                    'due_date' => $validated['renewal_date'], // Or same as issue date?
                    'Project_Name' => $validated['service_type'] . ' - ' . $validated['domain_name'],
                    'currency' => '$', // Default
                    'notes' => "Subscription for {$validated['domain_name']}",
                    'status' => 'paid', // Assuming subscription adds are paid/active
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                // Add Item to Invoice
                \App\Models\InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'Item' => $validated['service_type'],
                    'description' => "Subscription Fee for " . $validated['domain_name'],
                    'quantity' => 1,
                    'unit_price' => $validated['fee_amount'] ?? 0,
                    'amount' => $validated['fee_amount'] ?? 0,
                ]);

                $invoice->calculateTotals()->save();

                // Create Payment Record if paid amount > 0
                if (($validated['paid_amount'] ?? 0) > 0) {
                    \App\Models\Payment::create([
                        'invoice_id' => $invoice->id,
                        'amount' => $validated['paid_amount'],
                        'paid_at' => $validated['payment_date'] ?? now(),
                        'method' => $validated['payment_method'] ?? 'Unknown',
                        'note' => 'Subscription Payment',
                    ]);
                    // Re-calculate totals after payment add (handled by Payment model event usually, but explicit save ensures)
                    $invoice->refresh()->calculateTotals()->save();
                }

                // 2. Create Subscription Linked to Invoice
                $subscription = new \App\Models\Subscription();
                $subscription->fill([
                    'invoice_id' => $invoice->id, // LINKED
                    'email' => $client->email,
                    'business_name' => $client->business_name ?? $client->name,
                    'invoice_number' => $invoiceNumber, // Sync with invoice
                    'domain_name' => $validated['domain_name'],
                    'service_type' => $validated['service_type'],
                    'subscription_status' => $validated['subscription_status'],
                    'start_date' => $validated['start_date'],
                    'renewal_date' => $validated['renewal_date'],
                    'payment_date' => $validated['payment_date'],
                    'payment_method' => $validated['payment_method'],
                    'paid_amount' => $validated['paid_amount'] ?? 0,
                    'fee_amount' => $validated['fee_amount'] ?? 0,
                    'profit' => $validated['profit'] ?? 0,
                    'billing_cycle' => $validated['billing_cycle'],
                    'notification_status' => 'Pending',
                    'synced_at' => now(),
                ]);
                $subscription->save();

                // 3. Backup to Google Sheet (Best Effort - post transaction or inside)
                try {
                    $spreadsheetId = config('services.google.spreadsheet_id');
                    $headers = $this->sheetsService->getSheetData($spreadsheetId, 'Sheet1!1:1')[0] ?? [];
                    
                    if (!empty($headers)) {
                        $newRow = $this->mapSubscriptionToRow($subscription, $headers);
                        
                        Log::info('Backing up new subscription to Google Sheet...');
                        $this->sheetsService->appendRow($spreadsheetId, 'Sheet1', $newRow);
                    }
                } catch (\Exception $e) {
                     Log::error('Google Sheet Backup Failed (Create): ' . $e->getMessage());
                     // We don't rollback DB just for Sheet failure, just log it.
                }

            }); // End Transaction

            return redirect()->route('subscriptions.index')->with('success', 'Subscription & Invoice created successfully.');

        } catch (\Exception $e) {
             Log::error('Add Subscription Error: ' . $e->getMessage());
             return back()->with('error', 'Failed to add subscription: ' . $e->getMessage());
        }
    }

    /**
     * Helper to map subscription model to sheet row based on headers
     */
    private function mapSubscriptionToRow($subscription, $headers) {
        $row = [];
        foreach ($headers as $header) {
            $val = '';
            $h = trim(strtolower($header));

            if (in_array($h, ['invoice number', 'invoice #'])) $val = $subscription->invoice_number;
            elseif (in_array($h, ['email', 'client email'])) $val = $subscription->email;
            elseif (in_array($h, ['business name', 'company name'])) $val = $subscription->business_name;
            elseif (in_array($h, ['domain name', 'domain'])) $val = $subscription->domain_name;
            elseif (in_array($h, ['service type', 'service'])) $val = $subscription->service_type;
            elseif (in_array($h, ['status', 'notification status'])) $val = $subscription->notification_status;
            elseif (in_array($h, ['current subscription status', 'sub status'])) $val = $subscription->subscription_status;
            elseif (in_array($h, ['start date', 'start'])) $val = $subscription->start_date ? $subscription->start_date->format('d-m-Y') : '';
            elseif (in_array($h, ['renewal date', 'next renewal'])) $val = $subscription->renewal_date ? $subscription->renewal_date->format('d-m-Y') : '';
            elseif (in_array($h, ['payment date', 'paid date'])) $val = $subscription->payment_date ? $subscription->payment_date->format('d-m-Y') : '';
            elseif (in_array($h, ['payment method', 'method'])) $val = $subscription->payment_method;
            elseif (in_array($h, ['paid amount', 'amount'])) $val = $subscription->paid_amount;
            elseif (in_array($h, ['fee amount', 'fee', 'total fee'])) $val = $subscription->fee_amount;
            elseif (in_array($h, ['profit'])) $val = $subscription->profit;
            elseif (in_array($h, ['billing cycle', 'cycle'])) $val = $subscription->billing_cycle;
            
            $row[] = $val;
        }
        return $row;
    }
}
