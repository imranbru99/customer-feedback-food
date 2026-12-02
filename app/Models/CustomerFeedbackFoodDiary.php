<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodDiary extends Model
{
    protected $table = 'b0090_diary';

    protected $fillable = ['entry_title', 'owner_name', 'severity', 'minutes_spent', 'cost_impact', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
