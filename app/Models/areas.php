<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Courses;
use App\Models\Teachers;

class areas extends Model
{
    use HasFactory;

     public function courses(){

       return $this->hasMany(Courses::class);

    }

    public function teachers(){
        
         return $this->hasMany(Teachers::class);

    }


}
