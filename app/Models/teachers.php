<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Areas;
use App\Models\Courses;


class teachers extends Model
{
    use HasFactory;

    public function area(){

        return $this->belongsTo(Areas::class);

    }

        public function courses()
    {
        return $this->belongsToMany(Courses::class, 'course_teacher');
    }
}
