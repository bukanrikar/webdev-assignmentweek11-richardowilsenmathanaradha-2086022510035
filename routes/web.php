<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/projects', 'projects');
Route::view('/contact', 'contact');

Route::get('/blog', function () {
    $posts = Post::latest()->take(10)->get();
    return view('blog', compact('posts'));
});