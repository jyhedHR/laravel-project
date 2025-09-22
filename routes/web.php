<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\ArticleController;
use App\Http\Middleware\CheckAge;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home/{id?}',function($id=5){
   // return "Hello 5TWIN5".$id;
return view("home")->name("home");
})->where('id','[0-9]+');

Route::get('/advisor/{age}/{interet?}', function ($age, $interet = null) {
    return view("show", compact('age', 'interet'));
})->middleware( CheckAge::class);
Route::get('/refuse', function () {
    return view("refuse");
});
Route::get('/Articles', [ArticleController::class, 'article']);
Route::get('/dashboard', function () {
    return view("layout");
});

