<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CDN (untuk preview, di email biasanya inline CSS lebih aman) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-6">

    <div class="bg-white shadow-lg rounded-xl max-w-lg w-full p-8">
        <!-- Header -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Reset Password
        </h2>

        <!-- Greeting -->
        <p class="text-gray-700 mb-4">Halo <span class="font-semibold">{{ $username }}</span>,</p>

        <!-- Message -->
        <p class="text-gray-700 mb-4">
            Kami menerima permintaan reset password untuk akun Anda.
        </p>
        <p class="text-gray-700 mb-4">
            Klik tombol berikut untuk mengubah password:
        </p>

        <!-- Reset Link -->
        <div class="text-center my-6">
            <a href="{{ $url }}"
               class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition">
                Reset Password
            </a>
        </div>

        <!-- Info -->
        <p class="text-sm text-gray-500 mb-2">
            Link ini berlaku selama <span class="font-semibold">60 menit</span>.
        </p>
        <p class="text-sm text-gray-500">
            Jika Anda tidak meminta reset password, abaikan email ini.
        </p>
    </div>

</body>
</html>