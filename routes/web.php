<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    $posts = [];
    if(auth()->check()) {
        //$posts = Post::all(); // Fetch all posts with their associated user
    //$posts = Post::where('user_id', auth()->id())->get(); // Fetch posts for the authenticated user
    $posts = auth()->user()->posts()->latest()->get(); // Fetch posts for the authenticated user
    }
    
    return view('home', ['posts' => $posts]);
});

/*
Route::post('/register', function () {
    return 'Register Page';
});
*/

Route::post('/register',[UserController::class,  'register']);
Route::post('/logout',[UserController::class,  'logout']);
Route::post('/login',[UserController::class,  'login']);

//Blog posts
Route::post('/create-post', [PostController::class, 'createPost']);
Route::get('/edit-post/{post}', [PostController::class, 'showEditPost']);
Route::put('/edit-post/{post}', [PostController::class, 'updatePost']);
Route::delete('/delete-post/{post}', [PostController::class, 'deletePost']);
