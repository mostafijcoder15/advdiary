<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'heading', 
    ];

    // Relationship: Book has many Chapters
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
}
