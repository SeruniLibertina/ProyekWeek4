<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-white to-pink-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl w-96 p-8 relative">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-center text-blue-500 mb-6">Buat Akun Baru</h2>
        <p class="text-center text-gray-500 mb-6 text-sm">Isi data kamu untuk mendaftar</p>

        <!-- Error message -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Full Name -->
            <div>
                <input type="text" name="name" placeholder="Full Name" required
                       class="w-full px-4 py-2 border rounded-lg bg-pink-50 focus:outline-none focus:ring-2 focus:ring-pink-300 placeholder-gray-400">
            </div>

            <!-- Username -->
            <div>
                <input type="text" name="username" placeholder="Username" required
                       class="w-full px-4 py-2 border rounded-lg bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300 placeholder-gray-400">
            </div>

            <!-- Password -->
            <div>
                <input type="password" name="password" placeholder="Password" required
                       class="w-full px-4 py-2 border rounded-lg bg-pink-50 focus:outline-none focus:ring-2 focus:ring-pink-300 placeholder-gray-400">
            </div>

            <!-- Role / Level -->
            <div>
                <select name="role" required
                        class="w-full px-4 py-2 border rounded-lg bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300 text-gray-600">
                    <option value="" disabled selected>Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                </select>
            </div>

            <!-- Button -->
            <button type="submit"
                    class="w-full py-2 mt-2 bg-gradient-to-r from-blue-400 to-pink-400 text-white font-semibold rounded-lg shadow-md hover:scale-105 transform transition duration-300">
                Register
            </button>
        </form>

        <!-- Link tambahan -->
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600">Sudah punya akun?</p>
            <a href="{{ route('login') }}"> 
                Login Sekarang 
            </a>
        </div>
    </div>

</body>
</html>
