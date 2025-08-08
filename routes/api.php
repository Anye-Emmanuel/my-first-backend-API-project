<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/studentInfo', [StudentController:: class, 'studentInfo']);
Route::post('/register',[RegisterController:: class,'register']);

Route::get('/greet-user',function (Request $request){
 $name = $request->query('name','Guest');
 return response()->json([
    'message' => "Hello, $name! Welcome to our MTN MOMO API."
 ]);
});