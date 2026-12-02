<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodSupply extends Model
{
    protected $table = 'b0090_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
