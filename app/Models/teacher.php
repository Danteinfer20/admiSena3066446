<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
 

    // Un profesor puede enseñar muchos cursos
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    // Relación many-to-many a través de course_teacher
    public function coursesAssigned()
    {
        return $this->belongsToMany(Course::class);
    }
}