<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientApiController extends Controller
{
    public function getDetails(\App\Models\Client $client)
    {
        // Ensure user has access
        if (!auth()->user()->isAdmin() && auth()->id() !== $client->user_id) {
            abort(403);
        }

        $company = $client->company;
        $nextInvoiceNumber = $company ? $company->generateNextInvoiceNumber() : '';

        return response()->json([
            'email' => $client->email,
            'business_name' => $client->business_name ?? $client->name,
            'next_invoice_number' => $nextInvoiceNumber,
            'company_name' => $company->name ?? '',
        ]);
    }
}
