<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'MegaWeb Solutions',
                'logo_path' => 'logos/megaweb.png',
                'website' => 'https://megaweb.com',
                'address' => '123 Tech Street, Silicon Valley, CA 94000',
                'contact_number' => '+1-555-0123',
                'email' => 'info@megaweb.com',
                'reg_number' => 'MW123456789',
                'Vat_number' => 'VAT-MW987654321',
                'bank_details' => 'Bank of America - Account: 1234567890 - Routing: 021000021',
                'invoice_prefix' => 'MW',
                'invoice_last_number' => 0,
            ],
            [
                'name' => 'Digital Dynamics',
                'logo_path' => 'logos/digital.png',
                'website' => 'https://digitaldynamics.com',
                'address' => '456 Innovation Drive, Austin, TX 73000',
                'contact_number' => '+1-555-0456',
                'email' => 'contact@digitaldynamics.com',
                'reg_number' => 'DD987654321',
                'Vat_number' => 'VAT-DD123456789',
                'bank_details' => 'Chase Bank - Account: 9876543210 - Routing: 021000021',
                'invoice_prefix' => 'DD',
                'invoice_last_number' => 0,
            ],
            [
                'name' => 'CloudTech Systems',
                'logo_path' => 'logos/cloudtech.png',
                'website' => 'https://cloudtech.com',
                'address' => '789 Cloud Avenue, Seattle, WA 98100',
                'contact_number' => '+1-555-0789',
                'email' => 'support@cloudtech.com',
                'reg_number' => 'CT456789123',
                'Vat_number' => 'VAT-CT789123456',
                'bank_details' => 'Wells Fargo - Account: 5555555555 - Routing: 121000248',
                'invoice_prefix' => 'CT',
                'invoice_last_number' => 0,
            ],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}
