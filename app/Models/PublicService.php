<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicService extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'requirements',
        'procedure',
        'estimated_time',
        'fee_info',
        'status',
    ];

    public function letterRequests()
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
