@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">📚 Mini-LMS Dashboard</h2>

    <div class="row mb-4">

        <!-- Total Courses -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Courses</h5>
                    <h2>{{ $totalCourses }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Students</h5>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Teachers</h5>
                    <h2>{{ $totalTeachers }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-4">

        <!-- Manage Courses -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Course Management</h5>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary mt-2">
                        Manage Courses
                    </a>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Logged In User Info</h5>
                    <ul class="list-unstyled mb-0">
                        <li><strong>Username:</strong> {{ $userData['username'] ?? Auth::user()->name }}</li>
                        <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
                        <li><strong>Role:</strong> {{ $userData['role'] ?? 'N/A' }}</li>
                        <li><strong>Login Counter:</strong> {{ $userData['login_counter'] ?? 0 }}</li>
                        <li><strong>Last Login Time:</strong> {{ $userData['last_login_time'] ?? 'N/A' }}</li>
                        <li><strong>Course Details:</strong> 
                            Course: {{ $userData['details']['course'] ?? 'N/A' }}, 
                            Semester: {{ $userData['details']['semester'] ?? 'N/A' }}, 
                            Year: {{ $userData['details']['year'] ?? 'N/A' }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
