<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // Add this line
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(Post $post)
    {
        // dd("show");
        // Eloquent automatically finds the post based on the route parameter.
        // We eager load the 'comments' and the 'user' relationship on those comments.
        $post->load('comments.user');

        return view('posts.show', compact('post'));
    }



     /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        // dd("create");
        return view('posts.create');
    }

    /**
     * Store a newly created post in the database.
     */
    public function store(Request $request)
    {

        // dd("postsstore");
        // 1. Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // 2. Create the post and associate it with the authenticated user
       $post =    Auth::user()->posts()->create($validated);

        // 3. Redirect the user back with a success message
        // return redirect()->route('postsindex', $post)->with('success', 'Post created successfully!');
        return redirect()->route('posts.show', $post)->with('success', 'Post created successfully!');
    }

     public function postsindex()
    {
       
         $posts = Post::withCount('comments')->get();
        //   dd("postsindex".$posts);
    return view('posts.index', ['posts' => $posts]); // This links to the frontend part
        
    }

    public function index()
{
    $posts = Post::withCount('comments')->get();
    return response()->json($posts);
}


public function search(Request $request)
    {
        // Get the search term from the request's 'q' query parameter
        $query = $request->input('q');

        // Check if a query term was provided
        if ($query) {
            // Search the database for posts where the title or content contains the query term
            $posts = Post::where('title', 'like', "%{$query}%")
                         ->orWhere('content', 'like', "%{$query}%")
                         ->withCount('comments') // Eager load the comments count
                         ->get();
        } else {
            // If no search term, return an empty collection or all posts
            $posts = collect(); // Returns an empty collection to avoid errors
        }

        // Return the search results to the same view as your post index page
        return view('posts.index', compact('posts'));
    }

    public function showTop3Users()
    {
        $topUsers = User::withCount('posts')
            ->orderByDesc('posts_count')
            ->take(3)
            ->get();

            // dd($topUsers);
        return view('top3users', compact('topUsers'));
    }
    
}
