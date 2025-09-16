<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCenter extends Model
{
   
    // Un centro puede ofrecer muchos cursos
    public function course()
    {
        return $this->hasMany(Course::class);
    }
}