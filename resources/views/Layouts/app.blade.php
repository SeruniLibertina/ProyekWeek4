<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Student App' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">MyApp</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    @if(isset($user) && $user['role'] === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Users</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.courses.index') }}">Courses</a></li>
                    @elseif(isset($user) && $user['role'] === 'student')
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.courses.list') }}">Courses</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.crud.index') }}">My Data</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav ms-auto">
                    @if(isset($user))
                        <li class="nav-item">
                            <span class="navbar-text text-light me-3">Hi, {{ $user['name'] }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-danger" href="{{ route('logout') }}">Logout</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
