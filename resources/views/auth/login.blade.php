@extends('layouts.app')


@section('content')
    <div class="max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-6">Welcome back</h1>
        {{-- @if ($errors->any())
            <div id="error-message"
                class="fixed top-4 right-4 z-50 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-lg">
                {{ $errors->first() }}
            </div>

            <script>
                setTimeout(() => {
                    const el = document.getElementById('error-message');
                    if (el) {
                        el.style.transition = "opacity 0.5s ease";
                        el.style.opacity = 0;
                        setTimeout(() => el.remove(), 500);
                    }
                }, 3000);
            </script>
        @endif --}}


        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border px-3 py-2" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl border px-3 py-2" />
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded" /> Remember me
            </label>
            <button class="w-full rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Login</button>
        </form>
        <p class="mt-4 text-sm">No account? <a class="text-indigo-700 underline" href="{{ route('register') }}">Register</a>
        </p>
    </div>
@endsection
