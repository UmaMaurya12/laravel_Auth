<x-app-layout>
    <x-slot name="header">
         <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Top 3 Users with the Most Posts') }}
        </h2> 

         <a href="{{ route('postscreate') }}" class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
        Create Post
    </a>
</div>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Users by Posts</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <!-- <h1>Top 3 Users with the Most Posts</h1> -->

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>User Name</th>
                <th>Posts Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topUsers as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->posts_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

</x-slot>
</x-app-layout>