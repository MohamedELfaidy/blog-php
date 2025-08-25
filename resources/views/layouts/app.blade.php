<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Blog')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="bg-white border-b sticky top-0 z-10 shadow-sm">
        <nav class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('posts.index') }}" class="text-lg font-semibold">Blog</a>

            <div class="flex items-center gap-3">
                @auth
                    <span class="text-gray-700">Hello, {{ auth()->user()->name }}</span>
                    <a href="{{ route('posts.create') }}"
                        class="px-3 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 ml-3">New Post</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="px-3 py-2 rounded-xl bg-gray-200 hover:bg-gray-300">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl bg-gray-200 hover:bg-gray-300">Login</a>
                    <a href="{{ route('register') }}"
                        class="px-3 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">Register</a>
                @endauth
            </div>
        </nav>
    </header>


    <!-- Page Content -->
    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-6">
        @if (session('success'))
            <div id="flash-message"
                class="fixed top-4 right-4 z-50 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800 shadow-lg">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(() => {
                    const el = document.getElementById('flash-message');
                    if (el) {
                        el.style.transition = "opacity 0.5s ease";
                        el.style.opacity = 0;
                        setTimeout(() => el.remove(), 500); // remove after fade out
                    }
                }, 2000); // show for 3 seconds
            </script>
        @endif



        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <div class="font-semibold mb-1">Please fix the following:</div>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        @yield('content')
    </main>


    <!-- Footer -->
    <footer class="border-t py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Blog — Built with Laravel ❤
    </footer>
</body>
@if (session('success'))
    <div id="flash-success"
        class="fixed top-4 right-4 z-50 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 shadow-lg">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div id="flash-error"
        class="fixed top-4 right-4 z-50 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-lg">
        {{ session('error') }}
    </div>
@endif

<script>
    setTimeout(() => {
        document.querySelectorAll('#flash-success, #flash-error').forEach(el => {
            el.style.transition = "opacity 0.5s ease";
            el.style.opacity = 0;
            setTimeout(() => el.remove(), 500);
        });
    }, 2000);
</script>


</html>
