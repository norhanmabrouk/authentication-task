<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/users' , function () {
//     return "hi ";
// });

//group

//

Route::get('/users',[UserController::class,'index']);
Route::get('/users/{id}',[UserController::class,'show']);


//group
Route::get('/posts/register', [AuthController::class, 'index'])->name('users.register');
Route::post('/posts/register', [AuthController::class, 'store'])->name('users.store');
Route::get('/posts/login', [AuthController::class, 'login'])->name('users.login');
Route::post('/posts/authenticate', [AuthController::class, 'authenticate'])->name('users.authenticate');
Route::post('/posts/logout', [AuthController::class, 'logout'])->name('users.logout');

Route::middleware('auth')->group(function () {
    Route::controller(PostController::class)->group(function(){

        Route::get('/posts','index')->name('posts.index');
        Route::get('/posts/create','create')->name('posts.create');
        Route::get('/posts/{id}','show')->name('posts.show');
        Route::post('/posts','store')->name('posts.store');

        // update
        Route::get('/posts/edit/{id}','edit')->name('posts.edit'); // select one
        Route::put('/posts/update/{id}','update')->name('posts.update');

        // delete
        Route::delete('/posts/{id}','destroy')->name('posts.delete');

    });

    Route::controller(CommentController::class)->group(function(){
        Route::post('/posts/{id}/comments','store')->name('comments.store');
        Route::delete('/comments/{id}','destroy')->name('comments.delete');

    });
});



// group

// alias  name

