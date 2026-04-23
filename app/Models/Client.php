<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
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
        'business_name',
        'company_reg_number',
        'Vat_number',
        'email',
        'whatsapp',
        'phone',
        'address',
        'linked_company_id',
        'notes',
        'user_id',
        'website',
        'social_media_url',
        'company_logo',
        'profile_photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'linked_company_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
