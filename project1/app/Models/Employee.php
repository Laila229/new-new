<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
       protected $fillable = [
        'company_id',
        'name',
        'email',
        'password',
        'phone',
        'can_create',
        'can_print',
        'is_active',
    ];

    // تحويل الحقول للبوليان تلقائيًا
    protected $casts = [
        'can_create' => 'boolean',
        'can_print'  => 'boolean',
        'is_active'  => 'boolean',
    ];
      protected $hidden = ['password'];

      public function company()
     {
    return $this->belongsTo(Company::class);
    }

    public function createdInvoices()
    {
        return $this->hasMany(Invoice::class, 'created_by');
    }

    public function printedInvoices()
    {
        return $this->hasMany(Invoice::class, 'printed_by');
    }

    public function canCreate(): bool
{
    return $this->can_create && $this->is_active;
}

public function canPrint(): bool
{
    return $this->can_print && $this->is_active;
}

public function isActive(): bool
{
    return $this->is_active;
}
}
