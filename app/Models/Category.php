<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function umkms()
    {
        return $this->hasMany(Umkm::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
