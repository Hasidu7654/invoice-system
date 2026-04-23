<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Illuminate\Support\Facades\Log;

class GoogleSheetsService
{
    protected $client;
    protected $service;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setApplicationName('Invoice System');
        $this->client->setScopes([Sheets::SPREADSHEETS]); // Changed to allow writing

        $authConfig = config('services.google.sheets_credentials_path');
        $resolvedPath = null;
        
        // ... (path resolution logic)
        if ($authConfig) {
            $fullPath = base_path($authConfig);
            if (file_exists($fullPath)) {
                $resolvedPath = $fullPath;
            }
        }

        if (!$resolvedPath && ($envPath = env('GOOGLE_APPLICATION_CREDENTIALS'))) {
            $fullEnvPath = base_path($envPath);
            if (file_exists($fullEnvPath)) {
                $resolvedPath = $fullEnvPath;
            }
        }

        if ($resolvedPath) {
            $this->client->setAuthConfig($resolvedPath);
        } else {
            $this->client = null;
        }

        if ($this->client) {
            $this->service = new Sheets($this->client);
        }
    }

    /**
     * Get values from a spreadsheet.
     */
    public function getSheetData(string $spreadsheetId, string $range)
    {
        if (!$this->service) {
            throw new \Exception('Google Sheets Service not configured properly.');
        }

        try {
            $response = $this->service->spreadsheets_values->get($spreadsheetId, $range);
            return $response->getValues();
        } catch (\Exception $e) {
            Log::error('Google Sheets API Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update a specific cell in the spreadsheet.
     */
    public function updateCell(string $spreadsheetId, string $range, string $value)
    {
        if (!$this->service) {
            throw new \Exception('Google Sheets Service not configured properly.');
        }

        try {
            $body = new Sheets\ValueRange([
                'values' => [[$value]]
            ]);
            $params = ['valueInputOption' => 'RAW'];
            
            return $this->service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);
        } catch (\Exception $e) {
            Log::error('Google Sheets Update Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sync data from Google Sheet to Database.
     */
    public function syncToDatabase(string $spreadsheetId, string $range)
    {
        $values = $this->getSheetData($spreadsheetId, $range);

        if (empty($values)) {
            return [];
        }

        $headers = array_shift($values);
        $timestamp = now();

        $rowsToInsert = [];
        // Row index starts at 2 (1 is headers). 
        
        foreach ($values as $index => $row) {
            // Map row data to associative array based on headers
            $rowData = [];
            foreach ($headers as $hIndex => $header) {
                // Ensure we handle rows that might be shorter than headers
                $rowData[trim($header)] = $row[$hIndex] ?? '';
            }

            // Helper to find value by partial key match (case-insensitive)
            $getValue = function($keys) use ($rowData) {
                foreach ((array)$keys as $k) {
                    foreach ($rowData as $header => $value) {
                        if (strcasecmp(trim($header), $k) === 0 || stripos($header, $k) !== false) {
                            return trim($value);
                        }
                    }
                }
                return null;
            };

            // Parse Date Helper
            $parseDate = function($value) {
                if (!$value) return null;
                try {
                    return \Carbon\Carbon::parse($value)->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            };

            // Parse Money Helper
            $parseMoney = function($value) {
                if (!$value) return 0;
                return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            };

            $rowsToInsert[] = [
                'row_index' => $index + 2, 
                'email' => $getValue(['Email', 'Client Email']), 
                'invoice_number' => $getValue(['Invoice Number', 'Invoice #']),
                'business_name' => $getValue(['Business Name', 'Company Name']),
                'domain_name' => $getValue(['Domain Name', 'Domain']),
                'service_type' => $getValue(['Service Type', 'Service']), // New mapping
                'notification_status' => $getValue(['status', 'notification status']),
                'subscription_status' => $getValue(['Current Subscription Status', 'Sub Status']),
                'start_date' => $parseDate($getValue(['Start Date', 'Start'])), // New mapping
                'renewal_date' => $parseDate($getValue(['Renewal Date', 'Next Renewal'])),
                'payment_date' => $parseDate($getValue(['Payment Date', 'Paid Date'])),
                'payment_method' => $getValue(['Payment Method', 'Method']),
                'paid_amount' => $parseMoney($getValue(['Paid Amount', 'Amount'])),
                'fee_amount' => $parseMoney($getValue(['Fee Amount', 'Fee', 'Total Fee'])),
                'profit' => $parseMoney($getValue(['Profit'])),
                'billing_cycle' => $getValue(['Billing Cycle', 'Cycle']),
                'synced_at' => $timestamp,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        // Transaction to ensure atomicity
        \Illuminate\Support\Facades\DB::transaction(function () use ($rowsToInsert) {
             // Use delete instead of truncate to handle transactions correctly/safely
             \App\Models\Subscription::query()->delete();
             
             // Insert in chunks to avoid query limits
             foreach (array_chunk($rowsToInsert, 100) as $chunk) {
                 \App\Models\Subscription::insert($chunk);
             }
        });

        return $headers;
    }
    /**
     * Append a new row to the spreadsheet.
     */
    public function appendRow(string $spreadsheetId, string $range, array $rowValues)
    {
        if (!$this->service) {
            throw new \Exception('Google Sheets Service not configured properly.');
        }

        try {
            $body = new Sheets\ValueRange([
                'values' => [$rowValues]
            ]);
            $params = ['valueInputOption' => 'USER_ENTERED'];
            
            return $this->service->spreadsheets_values->append($spreadsheetId, $range, $body, $params);
        } catch (\Exception $e) {
            Log::error('Google Sheets Append Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update a range of cells (e.g. a whole row).
     */
    public function updateRow(string $spreadsheetId, string $range, array $rowValues)
    {
        if (!$this->service) {
            throw new \Exception('Google Sheets Service not configured properly.');
        }

        try {
            $body = new Sheets\ValueRange([
                'values' => [$rowValues]
            ]);
            $params = ['valueInputOption' => 'USER_ENTERED'];
            
            return $this->service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);
        } catch (\Exception $e) {
            Log::error('Google Sheets Update Row Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteRow(string $spreadsheetId, int $rowIndex)
    {
        if (!$this->service) {
            throw new \Exception('Google Sheets Service not configured properly.');
        }

        try {
            // Row index in API is 0-based. Our row_index is 1-based (following sheet UI).
            // But verify: row_index 2 is the first data row (index 1).
            $startIndex = $rowIndex - 1; 
            $endIndex = $startIndex + 1;

            $request = new \Google\Service\Sheets\Request([
                'deleteDimension' => [
                    'range' => [
                        'sheetId' => 0, // Assuming first sheet. Ideally pass sheetId or get it.
                        'dimension' => 'ROWS',
                        'startIndex' => $startIndex,
                        'endIndex' => $endIndex,
                    ]
                ]
            ]);

            $batchUpdateRequest = new \Google\Service\Sheets\BatchUpdateSpreadsheetRequest([
                'requests' => [$request]
            ]);

            return $this->service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);
        } catch (\Exception $e) {
            Log::error('Google Sheets Delete Row Error: ' . $e->getMessage());
            throw $e;
        }
    }
}
