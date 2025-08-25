@extends('layouts.app')

@section('title', 'Edit ' .$post->title)

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Post</h1>
    <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-4 max-w-2xl">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input name="title" value="{{ old('title', $post->title) }}" required
                class="w-full rounded-xl border px-3 py-2" />
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Content</label>
            <textarea name="content" rows="8" required
                class="w-full rounded-xl border px-3 py-2">{{ old('content', $post->content) }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <button class="rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Save Changes</button>
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
@endsection
