@extends('layouts.app')


@section('content')
    <div class="max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-6">Create your account</h1>
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border px-3 py-2" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border px-3 py-2" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl border px-3 py-2" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border px-3 py-2" />
            </div>
            <button class="w-full rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Register</button>
        </form>
        <p class="mt-4 text-sm">Already have an account? <a class="text-indigo-700 underline"
                href="{{ route('login') }}">Login</a></p>
    </div>
@endsection
