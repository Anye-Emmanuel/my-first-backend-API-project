<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(Request $request){
        $name = $request->input('name');
        $email = $request->input('email');
        return response() -> json([
        'message' => "Registration successful for $name with email.$email.",
         ['name' => $name, 'email' => $email]
        ]);
    }
}
