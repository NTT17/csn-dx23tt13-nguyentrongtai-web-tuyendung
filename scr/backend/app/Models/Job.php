<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_posts';
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}