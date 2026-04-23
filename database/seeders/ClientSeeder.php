<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Company;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        
        $clients = [
            [
                'name' => 'John Smith',
                'business_name' => 'Smith Enterprises',
                'company_reg_number' => 'SE123456',
                'Vat_number' => 'VAT-SE789012',
                'email' => 'john.smith@smithenterprises.com',
                'whatsapp' => '+1-555-1111',
                'phone' => '+1-555-2222',
                'address' => '100 Business Road, New York, NY 10001',
                'notes' => 'Regular client, prefers email communication',
                'linked_company_id' => 1, // MegaWeb Solutions
            ],
            [
                'name' => 'Sarah Johnson',
                'business_name' => 'Johnson Consulting',
                'company_reg_number' => 'JC789012',
                'Vat_number' => 'VAT-JC345678',
                'email' => 'sarah@johnsonconsulting.com',
                'whatsapp' => '+1-555-3333',
                'phone' => '+1-555-4444',
                'address' => '200 Consulting Lane, Boston, MA 02108',
                'notes' => 'VIP client, priority support',
                'linked_company_id' => 1, // MegaWeb Solutions
            ],
            [
                'name' => 'Michael Chen',
                'business_name' => 'Tech Innovations Inc',
                'company_reg_number' => 'TI345678',
                'Vat_number' => 'VAT-TI901234',
                'email' => 'mchen@techinnovations.com',
                'whatsapp' => '+1-555-5555',
                'phone' => '+1-555-6666',
                'address' => '300 Innovation Blvd, San Francisco, CA 94105',
                'notes' => 'Startup client, flexible payment terms',
                'linked_company_id' => 2, // Digital Dynamics
            ],
            [
                'name' => 'Emily Davis',
                'business_name' => 'Creative Agency',
                'company_reg_number' => 'CA901234',
                'Vat_number' => 'VAT-CA567890',
                'email' => 'emily@creativeagency.com',
                'whatsapp' => '+1-555-7777',
                'phone' => '+1-555-8888',
                'address' => '400 Design Street, Los Angeles, CA 90028',
                'notes' => 'Design and marketing projects',
                'linked_company_id' => 2, // Digital Dynamics
            ],
            [
                'name' => 'Robert Wilson',
                'business_name' => 'Wilson Manufacturing',
                'company_reg_number' => 'WM567890',
                'Vat_number' => 'VAT-WM234567',
                'email' => 'rwilson@wilsonmfg.com',
                'whatsapp' => '+1-555-9999',
                'phone' => '+1-555-0000',
                'address' => '500 Industrial Park, Chicago, IL 60601',
                'notes' => 'Large manufacturing orders',
                'linked_company_id' => 3, // CloudTech Systems
            ],
            [
                'name' => 'Lisa Anderson',
                'business_name' => 'Anderson Retail',
                'company_reg_number' => 'AR234567',
                'Vat_number' => 'VAT-AR890123',
                'email' => 'lisa@andersonretail.com',
                'whatsapp' => '+1-555-1234',
                'phone' => '+1-555-5678',
                'address' => '600 Shopping Mall, Miami, FL 33101',
                'notes' => 'Retail chain, multiple locations',
                'linked_company_id' => 3, // CloudTech Systems
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
