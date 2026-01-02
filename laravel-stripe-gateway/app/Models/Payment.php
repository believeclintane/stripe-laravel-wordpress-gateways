<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reference',
        'status',
        'amount',
        'currency',
        'stripe_session_id',
        'stripe_payment_intent_id',
    ];
}
