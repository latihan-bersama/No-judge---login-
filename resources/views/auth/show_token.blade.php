<!DOCTYPE html>
<html lang="en" class="transition-colors duration-300">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { primary: '#6366f1', secondary: '#22c55e' }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center px-4">

<!-- Dark Mode Toggle -->
<button id="darkToggle" 
        class="fixed top-5 right-5 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 p-2 rounded-full shadow">
    🌙
</button>

<div class="bg-white dark:bg-gray-800 w-full max-w-md rounded-2xl shadow-xl p-8">

    <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-6">Reset Password</h2>

    @if(session('error'))
        <div class="mb-4 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-300 p-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 p-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.reset.process') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="username" value="{{ $username }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Password Baru -->
        <div>
            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Password Baru</label>
            <div class="relative">
                <input type="password" name="password_baru" id="newPassword" required
                       class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 pr-10 focus:ring-primary focus:ring-1 outline-none">
                <button type="button" onclick="togglePassword('newPassword', this)"
                        class="absolute right-3 top-2.5 text-gray-500">👁️</button>
            </div>
            @error('password_baru')
            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Konfirmasi Password Baru</label>
            <div class="relative">
                <input type="password" name="password_baru_confirmation" id="confirmPassword" required
                       class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 pr-10 focus:ring-primary focus:ring-1 outline-none">
                <button type="button" onclick="togglePassword('confirmPassword', this)"
                        class="absolute right-3 top-2.5 text-gray-500">👁️</button>
            </div>
        </div>

        <button type="submit"
                class="w-full bg-gradient-to-r from-primary to-secondary text-white font-semibold py-2.5 rounded-lg">
            Reset Password
        </button>
    </form>

    <p class="mt-4 text-center">
        <a href="{{ route('login') }}" class="text-primary dark:text-secondary underline">Kembali ke Login</a>
    </p>
</div>

<!-- Scripts -->
<script>
    // Toggle password visibility
    function togglePassword(id, el) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
        el.textContent = input.type === 'password' ? '👁️' : '🙈';
    }

    // Dark mode toggle
    const html = document.documentElement;
    const toggleBtn = document.getElementById('darkToggle');
    toggleBtn.addEventListener('click', () => {
        html.classList.toggle('dark');
        toggleBtn.textContent = html.classList.contains('dark') ? '☀️' : '🌙';
    });
</script>

</body>
</html>
