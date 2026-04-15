<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <title>Register</title>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">

        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white tracking-wide">
                Create Account
            </h1>
            <p class="text-slate-300 text-sm mt-2">
                Register to get started
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Username -->
            <div>
                <label class="block text-sm text-slate-300 mb-2">Username</label>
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

                    <button 
                        type="button"
                        onclick="togglePassword('password', 'eye1')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white"
                    >
                        <i id="eye1" class="ri-eye-line text-xl"></i>
                    </button>
                </div>

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm text-slate-300 mb-2">Confirm Password</label>

                <div class="relative">
                    <input 
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        class="w-full px-4 py-3 pr-12 rounded-xl bg-slate-800/60 text-white border border-slate-700 focus:ring-2 focus:ring-indigo-500"
                    >

                    <button 
                        type="button"
                        onclick="togglePassword('password_confirmation', 'eye2')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white"
                    >
                        <i id="eye2" class="ri-eye-line text-xl"></i>
                    </button>
                </div>
            </div>
            <!-- Button -->
            <button 
                type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition shadow-lg shadow-indigo-500/30"
            >
                Sign Up
            </button>
        </form>

        <!-- Link to Login -->
        <p class="text-center text-slate-300 mt-4 text-sm">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                Sign In
            </a>
        </p>
    </div>

    <script>
        function togglePassword(fieldId, iconId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('ri-eye-line');
                icon.classList.add('ri-eye-off-line');
            } else {
                input.type = 'password';
                icon.classList.remove('ri-eye-off-line');
                icon.classList.add('ri-eye-line');
            }
        }
    </script>
</body>
</html>