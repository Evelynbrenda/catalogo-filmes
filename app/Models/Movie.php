<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'director',
        'release_year',
        'description',
        'genre',
        'rating',
        'cover_image',
    ];

    public function userWhoFavorites()
    {
        return $this->belongsToMany(User::class, 'favorite_movies')->withTimestamps();
    }

}
