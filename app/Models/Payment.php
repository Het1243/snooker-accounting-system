<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Laravel ko bata rahe hain ki table ka naam payments_ledger hai
    protected $table = 'payments_ledger';

    protected $fillable = ['user_id', 'amount_paid', 'payment_mode'];
}