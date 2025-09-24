


@extends('layouts.app')

@section('content')


<script>
    document.getElementById('comment-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        fetch(`/posts/${formData.get('post_id')}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(response => response.json())
          .then(data => {
            if (data.status === 'success') {
                alert('Comment added!');
                // Optionally, append the new comment to the list
            }
        });
    });
</script> 

 
<div class="container mx-auto p-4">

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

    <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
    <p class="text-gray-600 mb-4">By: {{ $post->user->name ?? 'Unknown' }}</p>

    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <p class="text-gray-800">{{ $post->content }}</p>
    </div>

    <div id="comments-list" class="mb-8">
         @if ($post->comments->count() > 0)
    <h3 class="text-xl font-semibold mb-4">Comments</h3>
    @foreach($post->comments as $comments)
        <div class="bg-gray-100 rounded-lg p-4 mb-2">
            <p class="text-gray-800">{{ $comments->comment }}</p>
            <p class="text-sm text-gray-500">By: {{ $comments->user->name }}</p>
        </div>
    @endforeach
     @else
            <p>No comments yet. Be the first to add one!</p>
        @endif
</div>



        <h3 class="text-xl font-semibold mb-4">Add a Comment</h3>
        @if (Auth::check())
            <form id="comment-form" method="POST" action="{{ route('comments.store', $post) }}">
                @csrf
                <div class="mb-4">
                    <textarea name="comment" rows="4" class="w-full border rounded-md p-2" required></textarea>
                </div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Post Comment
                </button>
                &nbsp;<a href="{{ route('postsindex') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
    Go Back
</a>
            </form>
        @else
            <p>You must be logged in to comment. <a href="{{ route('login') }}" class="text-blue-500">Log In</a></p>
        @endif


</div>
@endsection