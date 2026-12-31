<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmbulanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_code',
        'user_id',
        'patient_name',
        'pickup_address',
        'destination_hospital',
        'pickup_datetime',
        'notes',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'pickup_datetime' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
