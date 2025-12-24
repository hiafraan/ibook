<?php

use App\Http\Controllers\HomeController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [HomeController::class, 'index'])->name('blogs.index');
Route::get('/blog/{id}', [HomeController::class, 'show'])->name('blogs.show');


Route::get('/user/dashboard', function () {
    $blogs = Post::all();
    return view('backend/blogs/dashboard', compact('blogs'));
})->middleware(['auth', 'verified', 'role:user'])->name('user.dashboard');


Route::get('/admin/dashboard', function () {
    $blogs = Post::all();
    return view('backend/blogs/admin-dashboard', compact('blogs'));
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blog Routes
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::post('/posts/update/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::post('/posts/admin/update/{id}', [PostController::class, 'adminUpdate'])->name('admin.posts.update');
    Route::post('/posts/get', [PostController::class, 'show'])->name('posts.get');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
});

require __DIR__ . '/auth.php';
