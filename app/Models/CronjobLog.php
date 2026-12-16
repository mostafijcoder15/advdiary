<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CronjobLog extends Model
{
    protected $table = "cronjob_logs", $guarded=['id'];
}
