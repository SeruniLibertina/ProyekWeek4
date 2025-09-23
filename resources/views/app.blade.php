<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-white to-blue-50 min-h-screen font-sans text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-pink-400 to-blue-400 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold hover:text-white transition">MyApp</a>

            <div class="flex items-center gap-6">
                {{-- Menu sesuai role --}}
                @if(Session::get('user.role') === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="hover:underline transition">Kelola Users</a>
                    <a href="{{ route('admin.courses.index') }}" class="hover:underline transition">Kelola Courses</a>
                @elseif(Session::get('user.role') === 'student')

                    <a href="{{ route('student.crud.index') }}" class="hover:underline transition">My Data</a>
                @endif

                {{-- User info --}}
                <div class="relative group">
                    <div class="bg-white text-gray-700 px-4 py-2 rounded-lg shadow cursor-pointer flex items-center gap-2">
                        <span class="font-medium">{{ Session::get('user.name') }}</span>
                        <span class="text-sm text-gray-500">({{ Session::get('user.role') }})</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg hidden group-hover:block z-10">
                        <a href="#" class="block px-4 py-2 text-gray-700 border-b font-medium">
                            {{ Session::get('user.username') }}<br>
                            <small class="text-gray-500">{{ Session::get('user.role') }}</small>
                        </a>
                        <a href="{{ route('logout') }}" 
                           onclick="return confirm('Apakah Anda yakin ingin logout?')"
                           class="block px-4 py-2 text-red-600 hover:bg-red-100 font-semibold rounded-b-lg transition">
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        {{-- Alerts --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 border border-green-200 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 border border-red-200 p-4 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Content --}}
        @yield('content')
    </main>
</body>
</html>
