<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/projects', 'projects');
Route::view('/contact', 'contact');
Route::get('/blog', function () {
    $posts = Post::with('author')->latest()->get(); 
    return view('blog', compact('posts'));
});