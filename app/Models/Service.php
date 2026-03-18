<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'customer_id',
        'amount',
        'paid_amount',
        'balance',
        'due_date',
        'service_date',
        'description'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}