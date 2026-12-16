<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'title',
        'url_link',
    ];

    // Relationship: Chapter belongs to a Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relationship: Chapter has many SubChapters
    public function subChapters()
    {
        return $this->hasMany(SubChapter::class);
    }
}
