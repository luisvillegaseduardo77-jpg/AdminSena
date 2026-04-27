<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class teachers extends Model
{
    use HasFactory;

    public function area(){
        return $this -> belongsTo ('App\Models\Area');

    }

    public function course_teacher(){
        return $this -> hasMany ('App\Models\Course_teacher::Class');

    }
}
