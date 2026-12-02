<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodCrew extends Model
{
    protected $table = 'b0090_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'hours_week', 'review_on', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
