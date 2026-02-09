<!DOCTYPE html>
<html lang="en" class="transition-colors duration-300">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Tailwind dark mode class-based
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center px-4">

<div class="bg-white dark:bg-gray-800 w-full max-w-md rounded-2xl shadow-xl p-8 transition-all">

    <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-6">
        Lupa Password
    </h2>

    {{-- Error Message --}}
    @if(session('error'))
        <div class="mb-4 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-300 p-3 rounded-lg text-center">
            {{ session('error') }}
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 p-3 rounded-lg text-center">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('forgot.process') }}" class="space-y-4">
        @csrf

        {{-- Username Input --}}
        <div>
            <label for="username" class="block text-sm text-gray-700 dark:text-gray-300 mb-1 font-medium">
                Username
            </label>
            <input 
                type="text" 
                id="username"
                name="username" 
                value="{{ old('username') }}" 
                required
                placeholder="Masukkan username Anda"
                class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 focus:ring-2 focus:ring-primary focus:outline-none text-gray-900 dark:text-gray-100"
            >
            @error('username')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit Button --}}
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-semibold py-2.5 rounded-lg transition-transform hover:scale-[1.02] active:scale-95">
            Kirim Token
        </button>
    </form>

    {{-- Link Kembali ke Login --}}
    <p class="mt-4 text-center text-gray-700 dark:text-gray-300">
        <a href="{{ route('login') }}" class="text-blue-500 dark:text-indigo-400 underline hover:text-blue-600 dark:hover:text-indigo-500">
            Kembali ke Login
        </a>
    </p>

</div>

</body>
</html>
