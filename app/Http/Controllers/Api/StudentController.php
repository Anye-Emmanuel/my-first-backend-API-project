<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function studentInfo(){
     return response() -> json([
        ['name' => 'emma','matricule' => 'BIT001'],
        ['name' => 'paul','matricule' => 'BIT002'],
        ['name' => 'joy','matricule' => 'BIT003']
     ]);
    }
}
