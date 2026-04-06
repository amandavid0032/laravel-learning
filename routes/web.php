<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/test',function(){
   return view('test');
});


Route::get('/',[TestController::class,'showUsers']);
Route::post('/adduser',[TestController::class,'addUser'])->name('addUser');

Route::view('newuser','/create');

Route::resource('/user',UserController::class);