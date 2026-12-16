<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTokenComment extends Model
{
    use HasFactory;

    protected $table = 'support_token_comments';

    protected $fillable = [
        'token_id',
        'token_comment',
        'attatchment_id',
        'type',
        'client_read_at',
        'admin_read_at',
    ];
}
