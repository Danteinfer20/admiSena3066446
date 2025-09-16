<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class OrmController extends Controller
{
  public function consulta(){
 
 $teachers = Teacher::find(1);
        return $teachers;
        
    }
}

