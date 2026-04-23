<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, \Spatie\Activitylog\Traits\LogsActivity;

    public function getActivitylogOptions(): \Spatie\Activitylog\LogOptions
    {
        return \Spatie\Activitylog\LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();
    }

    protected $fillable = [
        'name',
        'logo_path',
        'website',
        'address',
        'contact_number',
        'email',
        'reg_number',
        'Vat_number',
        'bank_details',
        'invoice_prefix',
        'invoice_last_number',
        'default_notes',
        'default_terms',
        'default_payment_details',
    ];

    protected $casts = [
        'invoice_last_number' => 'integer',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'linked_company_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function generateNextInvoiceNumber()
    {
        return $this->invoice_prefix . str_pad($this->invoice_last_number + 1, 7, '0', STR_PAD_LEFT);
    }

    public function incrementInvoiceNumber()
    {
        $this->increment('invoice_last_number');
    }
}
