<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|max:2048', // 2MB Max
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'contact_number' => 'nullable|string|max:20',
            'reg_number' => 'nullable|string|max:50',
            'Vat_number' => 'nullable|string|max:50',
            'bank_details' => 'nullable|string',
            'invoice_prefix' => 'required|string|max:10',
            'invoice_last_number' => 'nullable|integer',
        ];
    }
}
