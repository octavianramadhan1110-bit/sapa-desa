<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'fiscal_year',
        'type',
        'sector_name',
        'budget_amount',
        'realized_amount',
        'notes',
    ];

    protected $casts = [
        'fiscal_year' => 'integer',
        'budget_amount' => 'integer',
        'realized_amount' => 'integer',
    ];
}
