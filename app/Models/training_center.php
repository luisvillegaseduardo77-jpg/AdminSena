<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Courses;

class training_center extends Model
{
    use HasFactory;

    public function courses(){
        return $this->hasMany(Courses::class);

    }
    
}
