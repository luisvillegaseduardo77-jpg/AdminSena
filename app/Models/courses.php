<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class courses extends Model
{
    use HasFactory;

    public function apprentices(){
        return $this -> hasMany ('App\Models\Apprentices::class');

    }

     public function area(){
        return $this -> belongsTo ('App\Models\Area::class');

    }

    public function training_center(){
        return $this -> belongsTo ('App\Models\Training_center::class');

    }

    public function course_teacher(){
        return $this -> belongsTo ('App\Models\Course_teacher::class');

    }

    
}
