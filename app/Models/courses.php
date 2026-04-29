<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Apprentices;
use App\Models\Areas;
use App\Models\Training_center;
use App\Models\Teachers;



class Courses extends Model
{
    use HasFactory;

    public function apprentices(){
        return $this->hasMany(Apprentices::class);

    }

     public function area(){
         return $this->belongsTo(Areas::class);

    }

    public function trainingCenter()
{
    return $this->belongsTo(Training_center::class);
}



public function teachers()
{
    return $this->belongsToMany(Teachers::class, 'course_teachers', 'course_id', 'teacher_id');
}



}
