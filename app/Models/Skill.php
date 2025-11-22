<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['type', 'title', 'progress', 'color', 'short_description', 'long_description'];

    public function works()
    {
        return $this->belongsToMany(Work::class);
    }
}
