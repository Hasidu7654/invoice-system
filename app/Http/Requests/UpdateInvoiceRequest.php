<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // company_id is disabled in edit view and shouldn't be changed
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'status' => 'required|in:draft,sent,paid,partially_paid,cancelled',
            'Project_Name' => 'nullable|string|max:255',
            'currency' => 'required|string|size:3',
            'notes' => 'nullable|string',
            'is_locked' => 'boolean',
            
             // Items
            'items' => 'required|array|min:1',
            'items.*.Item' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
             'items.*.id' => 'nullable|exists:invoice_items,id',
            
            // Tax/Discount
             'tax' => 'nullable|numeric|min:0',
             'discount' => 'nullable|numeric|min:0',
        ];
    }
}
