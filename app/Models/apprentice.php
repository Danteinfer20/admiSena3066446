<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apprentice extends Model
{
    
    // Un aprendiz pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Un aprendiz tiene un computador asignado (1:1)
    public function computer()
    {
        return $this->belongsTo(Computer::class, );
    }
}