<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <title>Login</title>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">

        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white tracking-wide">
                Welcome Back
            </h1>
            <p class="text-slate-300 text-sm mt-2">
                Please login to your account
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="bg-green-500/20 text-green-400 p-3 rounded-lg text-sm mb-4">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- username -->
            <div>
                <label class="block text-sm text-slate-300 mb-2">usernmae</label>
                <input 
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    class="w-full px-4 py-3 rounded-xl bg-slate-800/60 text-white border border-slate-700 focus:ring-2 focus:ring-indigo-500"
                >
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm text-slate-300 mb-2">Password</label>

                <div class="relative">
                    <input 
                        type="password"
                        name="password"
                        id="password"
                        required
                        class="w-full px-4 py-3 pr-12 rounded-xl bg-slate-800/60 text-white border border-slate-700 focus:ring-2 focus:ring-indigo-500"
                    >

                    <!-- Eye Icon -->
                    <button 
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white"
                    >
                        <i id="eyeIcon" class="ri-eye-line text-xl"></i>
                    </button>
                </div>

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <button 
                type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition shadow-lg shadow-indigo-500/30"
            >
                Sign In
            </button>

        </form>

        <p class="text-center text-slate-300 mt-4 text-sm">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                Sign Up
            </a>
        </p>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('ri-eye-line');
                icon.classList.add('ri-eye-off-line');
            } else {
                password.type = 'password';
                icon.classList.remove('ri-eye-off-line');
                icon.classList.add('ri-eye-line');
            }
        }
    </script>
</body>
</html>
