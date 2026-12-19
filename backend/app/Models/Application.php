<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $guarded = [];

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_post_id');
    }
}