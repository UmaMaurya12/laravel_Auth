@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    

 <form action="{{ route('posts.search') }}" method="GET" class="mb-6 flex">
        <input type="text" name="q" placeholder="Search posts..." class="w-full border rounded-md p-2">
        <button type="submit" class="bg-blue-500 text-black font-bold py-2 px-4 rounded ml-2">
            Search
        </button>
    </form>

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif
    <!-- <h1 class="text-2xl font-bold mb-4">All Blog Posts index</h1>  -->
     <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">All Blog Posts index</h1>
    <a href="{{ route('postscreate') }}" class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
        Create Post
    </a>
</div>

    @foreach($posts as $post)
    <div class="bg-white shadow-md rounded-lg p-2 mb-2">
        <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
        <p class="text-gray-600">By: {{ $post->user->name ?? 'Unknown' }}</p>

        <h2 class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">{{ $post->content }}</h2>
        <p class="text-sm text-gray-400">Comments: {{ $post->comments_count }}</p>
        <div class="mt-4">
            <a href="/posts/{{ $post->id }}" class="text-blue-500 hover:underline">ReadMore</a>
        </div>
    </div>
    @endforeach
</div>
@endsection