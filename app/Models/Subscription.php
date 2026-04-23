<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'row_index', 
        'invoice_number',
        'email', 
        'business_name',
        'domain_name',
        'service_type', // New
        'notification_status',
        'subscription_status',
        'start_date', // New
        'renewal_date',
        'payment_date',
        'payment_method', // New
        'paid_amount',
        'profit',
        'billing_cycle',
        'synced_at',
        'invoice_id',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    protected $casts = [
        'renewal_date' => 'date',
        'payment_date' => 'date',
        'start_date' => 'date', // New
        'paid_amount' => 'decimal:2',
        'profit' => 'decimal:2',
        'synced_at' => 'datetime',
    ];
    //
}
