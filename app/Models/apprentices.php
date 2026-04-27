<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class apprentices extends Model
{
    use HasFactory;



    public function course()
    {
        return $this->belongsTo(App\Models\Courses::class);
    }


     public function computer()
    {
        return $this->hasMany(App\Models\Computers::class);
    }

    
}
