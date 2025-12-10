<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Http\Controllers\CkEditorController;

Route::get('/', function () {
    $posts = Post::all();
    return view('welcome', compact('posts'));
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('ckeditor-image-upload', [CkEditorController::class, 'index'])->name('ckeditor-image-upload');

Route::resource('/manage-post', App\Http\Controllers\PostController::class);
