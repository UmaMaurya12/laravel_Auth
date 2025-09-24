<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

// API to list all posts with comments count



Route::get('/posts', [PostController::class, 'index']);

Route::post('/posts/{post}/comments', [CommentController::class, 'storeApi']);

// API to list all posts with comments count
// Route::get('/posts', function () {
//     $posts = Post::withCount('comments')->get();
//     return view('posts.index', ['posts' => $posts]); // This links to the frontend part
// });

// API to get posts of a particular user
Route::get('/users/{user}/posts', function ($user) {
    $posts = Post::where('user_id', $user)->with('comments')->get();
    return $posts;
});

// API to search posts by keyword in title or content
Route::get('/posts/search', function (Request $request) {
    $keyword = $request->input('q');
    $posts = Post::where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%")
                  ->with('user', 'comments')
                  ->get();
    return $posts;
});

// API to create a post (requires logged-in user)
Route::post('/posts', function (Request $request) {
    $request->validate([
        'title' => 'required|max:255',
        'content' => 'required',
    ]);

    $post = auth()->user()->posts()->create([
        'title' => $request->title,
        'content' => $request->content,
    ]);

    return response()->json($post, 201);
})->middleware('auth');
