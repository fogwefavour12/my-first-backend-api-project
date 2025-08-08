<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\Studentcontroller;
use App\http\Controllers\api\registercontroller;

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
Route::get('/hello',function(){
    return response() ->json([

        'firstName' => 'che',
        'lastName' => 'david',
        'email' => 'che@gmail.com',
        'dop' => '1999-01-01',
        'pob' => 'bamenda',
        'address' => 'bamenda,cameroon',
        'phone' => '+237 472389238',
        'message' => 'Hello,world!'
]); 
});
Route::get('/studentinfo', [StudentController:: class,'studentinfo']);
Route::post('/register', [Registercontroller:: class,'register']);

Route::get('/greet-user', function (Request $request){
     $name = $request ->query('name', 'Guest');
     return response() ->json([
      "message' => 'Hello, $name! welcome to our MTN MOMO API."
     ]);



});