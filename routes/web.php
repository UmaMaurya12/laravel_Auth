<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ShapeController;

Route::get('/shapes', [ShapeController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


///////////////////////////////////////////////////////////////



Route::post('/posts/{post}/comments', function (Request $request, Post $post) {
    $request->validate(['comment' => 'required']);
    $post->comments()->create([
        'user_id' => auth()->id(),
        'comment' => $request->comment,
    ]);
    return response()->json(['status' => 'success']);
})->middleware('auth');



Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');


    // Route to display the create post form
Route::get('/postscreate', [PostController::class, 'create'])->name('postscreate')->middleware('auth');

// Route::get('/postsindex', [PostController::class, 'show'])->name('postsindex')->middleware('auth');
Route::get('/postsindex', [PostController::class, 'postsindex'])->name('postsindex')->middleware('auth');
// Route to handle the post creation
Route::post('/postsstore', [PostController::class, 'store'])->name('postsstore')->middleware('auth');



// Route to store a new comment on a specific post
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->name('comments.store')
    ->middleware('auth');


    //Route to search posts
    Route::get('/posts/search', [PostController::class, 'search'])->name('posts.search');

    
//Route to showTop3Users
     Route::get('/showTop3Users', [PostController::class, 'showTop3Users'])->name('showTop3Users');