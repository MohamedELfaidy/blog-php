@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
    <p class="text-gray-600 mb-4">By {{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}</p>
    <div class="text-gray-800 leading-relaxed">
        {{ $post->content }}
    </div>
</div>
@endsection
