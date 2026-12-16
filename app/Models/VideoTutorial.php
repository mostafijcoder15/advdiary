<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoTutorial extends Model
{
    use HasFactory;

    protected $guarded = ['id']; 
    protected $table = 'video_tutorials';

    public $fillable =[ 
        'title',
        'description',
        'time_duration',
        'video_type',
        'uploaded_video',
        'youtube_link',
        'thumbnail',
        'status', 
    ];
}
