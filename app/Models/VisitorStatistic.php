<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorStatistic extends Model
{
    protected $fillable = [
        'statistic_date',
        'page_views',
        'unique_visitors',
    ];

    protected $casts = [
        'statistic_date' => 'date',
        'page_views' => 'integer',
        'unique_visitors' => 'integer',
    ];
}
