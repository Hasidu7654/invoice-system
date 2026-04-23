<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes, \Spatie\Activitylog\Traits\LogsActivity;

    public function getActivitylogOptions(): \Spatie\Activitylog\LogOptions
    {
        return \Spatie\Activitylog\LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();
    }

    protected $fillable = [
        'invoice_number',
        'invoice_template',
        'company_id',
        'client_id',
        'issue_date',
        'due_date',
        'status',
        'Project_Name',
        'subtotal',
        'tax',
        'discount',
        'discount_amount',
        'total',
        'currency',
        'notes',
        'pdf_path',
        'is_locked',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'is_locked' => 'boolean',
    ];
    // Computed discount amount (percentage of subtotal)
    public function getDiscountAmountAttribute()
    {
        return ($this->discount > 0) ? ($this->subtotal * $this->discount / 100) : 0;
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum('line_total');
        // Calculate discount as percentage of subtotal
        $discountAmount = ($this->discount > 0) ? ($this->subtotal * $this->discount / 100) : 0;
        $this->total = $this->subtotal + $this->tax - $discountAmount;
        // Store computed discount amount for display if needed
        $this->discount_amount = $discountAmount;
        
        $paidAmount = $this->payments->sum('amount');
        
        if ($paidAmount >= $this->total) {
            $this->status = 'paid';
        } elseif ($paidAmount > 0) {
            $this->status = 'partially_paid';
        } else {
            // Revert to sent or draft if needed, but usually we don't revert to draft from paid/sent via payment
            // logic alone, but ensuring it doesn't get stuck in 'paid' if payment is removed.
            // For now, if 0 payment, we keep existing status unless it was paid/partial.
            if ($this->status === 'paid' || $this->status === 'partially_paid') {
                 $this->status = 'sent';
            }
        }
        
        return $this;
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments->sum('amount');
    }

    public function getOutstandingAmountAttribute()
    {
        return $this->total - $this->paid_amount;
    }
}
