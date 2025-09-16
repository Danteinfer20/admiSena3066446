<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
   

    // Un curso pertenece a un área
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    // Un curso pertenece a un centro de formación
    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    // Un curso puede tener muchos aprendices
    public function apprentices()
    {
        return $this->hasMany(Apprentice::class);
    }

    // Relación many-to-many con profesores
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }
}