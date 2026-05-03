<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'donation_type',
        'recurring_interval',
        'amount',
        'currency',
        'cover_fee',
        'donation_fund',
        'donation_area',
        'message',
        'payment_method',
        'status',
        'sender_info',
        'transaction_id',
        'admin_note',
        'payment_proof',

    ];
}
