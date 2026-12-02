<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodParty extends Model
{
    protected $table = 'b0090_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'owner_name', 'external_ref'];

    protected $casts = ['house_account' => 'boolean'];
}
