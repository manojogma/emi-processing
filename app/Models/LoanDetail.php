<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'clientId',
        'num_of_payment',
        'first_payment_date',
        'last_payment_date',
        'loan_amount',
    ];

    protected $casts = [
        'first_payment_date' => 'date:Y-m-d',
        'last_payment_date' => 'date:Y-m-d',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
