<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackFoodRecord extends Model
{
    protected $table = 'b0090_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'opened_on', 'priority_band', 'source_name'];

    protected $casts = ['opened_on' => 'date'];
}
