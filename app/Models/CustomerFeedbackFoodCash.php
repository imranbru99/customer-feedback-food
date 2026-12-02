<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodCash extends Model
{
    protected $table = 'b0090_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'paid_amount', 'money_state', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
