<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
 

    // Un computador pertenece a un solo aprendiz (1:1)
    public function apprentice()
    {
        return $this->hasOne(Apprentice::class);
    }
}