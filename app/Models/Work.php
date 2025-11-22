<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = ['title', 'type', 'short_description', 'long_description'];

    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }
}