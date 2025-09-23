<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-100 via-white to-blue-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl w-96 p-8 relative">
        
        <!-- Ornamen lucu -->
        <div class="absolute -top-5 -right-5 bg-pink-300 w-12 h-12 rounded-full flex items-center justify-center text-white shadow-md">
            💫
        </div>

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-center text-pink-500 mb-6">Welcome Back 🌸</h2>
        <p class="text-center text-gray-500 mb-6 text-sm">Silakan login untuk melanjutkan</p>

        <!-- Error message -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <!-- Username -->
            <div>
                <input type="text" name="username" placeholder="Username" required
                       class="w-full px-4 py-2 border rounded-lg bg-pink-50 focus:outline-none focus:ring-2 focus:ring-pink-300 placeholder-gray-400">
            </div>
            <!-- Password -->
            <div>
                <input type="password" name="password" placeholder="Password" required
                       class="w-full px-4 py-2 border rounded-lg bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300 placeholder-gray-400">
            </div>
            <!-- Button -->
            <button type="submit"
                    class="w-full py-2 mt-2 bg-gradient-to-r from-pink-400 to-blue-400 text-white font-semibold rounded-lg shadow-md hover:scale-105 transform transition duration-300">
                Login 
            </button>
        </form>

        <!-- Link tambahan -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-pink-500 font-semibold hover:underline">Daftar</a>
        </p>
    </div>

</body>
</html>
