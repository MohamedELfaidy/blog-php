@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Create a New Post</h1>
    <form action="{{ route('posts.store') }}" method="POST" class="space-y-4 max-w-2xl">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input name="title" value="{{ old('title') }}" required class="w-full rounded-xl border px-3 py-2" />
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Content</label>
            <textarea name="content" rows="8" required
                class="w-full rounded-xl border px-3 py-2">{{ old('content') }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <button class="rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Publish</button>
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
@endsection
