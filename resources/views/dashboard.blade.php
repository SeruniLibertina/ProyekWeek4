@extends('app')

@section('title', $title ?? 'Dashboard')

@section('content')
<div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2>Dashboard</h2>
    
    <!-- Welcome Section -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 8px; margin: 1rem 0;">
        <h3 style="margin: 0 0 0.5rem 0;">Selamat Datang, {{ Session::get('user.name') }}!</h3>
        <p style="margin: 0; opacity: 0.9;">Anda login sebagai: <strong>{{ Session::get('user.username') }}</strong></p>
        <p style="margin: 0.5rem 0 0 0;">Role: <span style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.8rem; border-radius: 20px; font-size: 0.9rem;">{{ ucfirst(Session::get('user.role')) }}</span></p>
    </div>

    @if(Session::get('user.role') === 'admin')
        <!-- Admin Dashboard -->
        <div style="margin-top: 2rem;">
            <h3 style="color: #333; margin-bottom: 1rem;">Statistik</h3>
            
            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: white; padding: 1.5rem; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; font-size: 2.5rem;">{{ $totalUsers ?? 0 }}</h2>
                    <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Total Users</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #4ecdc4, #44a08d); color: white; padding: 1.5rem; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; font-size: 2.5rem;">{{ $totalStudents ?? 0 }}</h2>
                    <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Total Students</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #45b7d1, #3498db); color: white; padding: 1.5rem; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; font-size: 2.5rem;">{{ $totalCourses ?? 0 }}</h2>
                    <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Total Courses</p>
                </div>
                
                <div style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white; padding: 1.5rem; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; font-size: 2.5rem;">{{ $totalAdmins ?? 0 }}</h2>
                    <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Total Admins</p>
                </div>
            </div>

            <!-- Admin Menu -->
            <h3 style="color: #333; margin-bottom: 1rem;">Menu Administrasi</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                <div style="background: #fff3e0; border: 1px solid #ffcc02; border-radius: 8px; padding: 1.5rem;">
                    <h4 style="color: #f57c00; margin: 0 0 1rem 0;">👥 Kelola Users</h4>
                    <p style="color: #666; margin: 0 0 1rem 0;">Tambah, edit, dan hapus users dalam sistem</p>
                    <p style="color: #999; font-size: 0.9rem; margin: 0 0 1rem 0;">Total: {{ $totalUsers ?? 0 }} users</p>
                    <a href="{{ route('admin.users.index') }}" style="background:#f57c00; color:white; padding:0.5rem 1rem; border-radius:4px; text-decoration:none;">Kelola Users</a>
                </div>
                
                <div style="background: #e8f5e8; border: 1px solid #4caf50; border-radius: 8px; padding: 1.5rem;">
                    <h4 style="color: #2e7d32; margin: 0 0 1rem 0;">📚 Kelola Courses</h4>
                    <p style="color: #666; margin: 0 0 1rem 0;">Tambah, edit, dan hapus mata kuliah</p>
                    <p style="color: #999; font-size: 0.9rem; margin: 0 0 1rem 0;">Total: {{ $totalCourses ?? 0 }} courses</p>
                    <a href="{{ route('admin.courses.index') }}" style="background:#2e7d32; color:white; padding:0.5rem 1rem; border-radius:4px; text-decoration:none;">Kelola Courses</a>
                </div>
            </div>
        </div>

    @else
        <!-- Student Dashboard -->
        <div style="margin-top: 2rem;">
            <div style="background: #e3f2fd; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #2196f3;">
                <h3 style="margin: 0 0 0.5rem 0; color: #1976d2;">📚 Mata Kuliah Tersedia</h3>
                <p style="margin: 0; color: #333;">Ada <strong>{{ $coursesCount ?? 0 }} mata kuliah</strong> yang bisa Anda ambil</p>
            </div>

            @if(isset($availableCourses) && $availableCourses->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                    @foreach($availableCourses as $course)
                        <div style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 1.5rem;">
                            <h4 style="color: #495057; margin: 0 0 0.5rem 0;">{{ $course->name }}</h4>
                            <p style="color: #6c757d; margin: 0 0 1rem 0; font-size: 0.9rem;">{{ $course->description ?? 'Deskripsi mata kuliah' }}</p>
                            
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="background: #007bff; color: white; padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.8rem;">
                                    {{ $course->credits ?? 3 }} SKS
                                </span>
                                <button style="background: #28a745; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                                    Ambil
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 3rem; color: #6c757d;">
                    <h3>Belum ada mata kuliah tersedia</h3>
                    <p>Silahkan hubungi admin untuk informasi lebih lanjut</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Session Info (Debug) -->
    <div style="margin-top: 3rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #6c757d;">
        <h4 style="color: #495057;">🔍 Informasi Session</h4>
        <div style="font-family: monospace; font-size: 0.9rem; color: #6c757d;">
            <p><strong>User ID:</strong> {{ Session::get('user.id') }}</p>
            <p><strong>Username:</strong> {{ Session::get('user.username') }}</p>
            <p><strong>Full Name:</strong> {{ Session::get('user.name') }}</p>
            <p><strong>Role:</strong> {{ Session::get('user.role') }}</p>
        </div>
    </div>
</div>
@endsection
