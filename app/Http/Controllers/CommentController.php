<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
     public function store(Request $request, Post $post)
    {
        // $request->validate(['comment' => 'required|string|max:1000']);
         // The validate() method returns the validated data 
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

       // 2. Create the comment and associate it with the post and the authenticated user
        $post->comments()->create([
            'user_id' => Auth::id(), // Get the ID of the logged-in user
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

     // New method for AJAX/API submissions
    // public function storeApi(Request $request, Post $post)
    // {
    //     $request->validate(['comment' => 'required|string']);

    //     $comment = $post->comments()->create([
    //         'user_id' => Auth::id(),
    //         'content' => $request->comment,
    //     ]);

    //     // Return a JSON response with the new comment data
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Comment added successfully.',
    //         'comment' => $comment
    //     ]);
    // }
}
