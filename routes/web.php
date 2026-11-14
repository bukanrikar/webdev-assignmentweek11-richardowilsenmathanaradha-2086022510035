<?php

use Illuminate\Support\Facades\Route;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;

Route::view('/', 'home');
Route::view('/projects', 'projects');
Route::view('/blog', 'blog');
Route::view('/contact', 'contact');

Route::get('/about', function () {
    $profile = Profile::first();
    $skills = Skill::all();
    $experiences = Experience::all();
    
    return view('about', compact('profile', 'skills', 'experiences'));
});