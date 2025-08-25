@extends('layouts.app')

@section('title', request('mine') ? 'My Posts' : 'All Posts')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">
                <a href="{{ route('posts.index') }}" class="hover:underline text-blue-600">
                    {{ request('mine') ? 'My Posts' : 'All Posts' }}
                </a>
            </h1>


            <form method="GET" action="{{ route('posts.index') }}" class="flex space-x-2 items-center ml-4">
                <select name="sort_by" class="border rounded px-2 py-1 text-sm w-32">
                    <option value="created_at" {{ $sort_by === 'created_at' ? 'selected' : '' }}>Time</option>
                    <option value="user_id" {{ $sort_by === 'user_id' ? 'selected' : '' }}>User</option>
                </select>

                <select name="order" class="border rounded px-2 py-1 text-sm w-28">
                    <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Ascending</option>
                    <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Descending</option>
                </select>

                <button type="submit" class="bg-blue-600 text-white text-sm px-3 py-1 rounded hover:bg-blue-700">
                    Apply
                </button>
            </form>

        </div>

        @auth
            <div class="flex gap-5">
                <a href="{{ route('posts.create') }}" class="px-3 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                    Write a Post
                </a>

                <a href="{{ route('posts.index', array_merge(request()->all(), ['mine' => 1])) }}"
                    class="px-3 py-2 rounded-xl bg-green-600 text-white hover:bg-green-700">
                    My Posts
                </a>
            </div>
        @endauth

    </div>


    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($posts as $post)
            <article class="rounded-2xl border bg-white p-4 shadow-sm mb-4">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-semibold">
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline">
                            {{ $post->title }}
                        </a>
                    </h2>

                    @if (auth()->id() === $post->user_id)
                        <div class="flex gap-2">
                            <a href="{{ route('posts.edit', $post) }}"
                                class="text-sm px-2 py-1 rounded-lg bg-yellow-100 hover:bg-yellow-200">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm px-2 py-1 rounded-lg bg-red-100 hover:bg-red-200">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>

                <p class="text-sm text-gray-500 mb-2">by <span class="font-medium">{{ $post->user->name }}</span> ·
                    {{ $post->created_at->diffForHumans() }}</p>

                <p class="text-gray-700">{{ \Illuminate\Support\Str::limit($post->content, 200, '...') }}</p>
                <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline text-sm">Read More</a>
            </article>
        @empty
            <p>No posts yet.</p>
        @endforelse
    </div>

    <!-- Pagination counter UNDER the posts -->
    <p class="text-gray-500 text-sm mt-4">
        Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} results
    </p>

    <!-- Pagination links -->
    <div class="mt-2">{{ $posts->links() }}</div>


    <div class="mt-6">{{ $posts->links() }}</div>
@endsection
