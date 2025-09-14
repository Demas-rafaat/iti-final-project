<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});

// defined a new route so the user can access the new route throw the browser

Route::get('/blog',[BlogController::class,'firstaction'])->name ('blogs.index');


Route::get('/blog/create',[BlogController::class,'create'])->name ('blogs.create');

Route::post('/blog',[BlogController::class,'store']) ->name('blogs.store');





Route::get('/blog/{blog}',[BlogController::class,'show'])->name ('blogs.show');

Route::get('blog/{blog}/edit',[BlogController::class,'edit'])->name('blogs.edit');

Route::put('/blog/{blog}',[BlogController::class,'update'])->name ('blogs.update');

Route::delete('/blog/{blog}',[BlogController::class,'delete'])->name ('blogs.delete');
// defined a controller that render the view

// define the view that contain list of posts

// remove any html static data from the view

//DATAbase

// structure change for database (create table,edit column,remove column)

//operations on database (insert record ,edit record,delete record)
