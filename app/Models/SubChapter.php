<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubChapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'title',
        'url_link',
    ];

    // Relationship: SubChapter belongs to a Chapter
   public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

}
