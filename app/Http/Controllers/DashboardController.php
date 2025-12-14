<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        // Get user JSON from session
        $userJson = Session::get('user_json', '{}'); // default empty JSON
        $userData = json_decode($userJson, true);

        // Get counts
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();

        // Pass data to dashboard view
        return view('dashboard', compact('userData', 'totalCourses', 'totalStudents', 'totalTeachers'));
    }
}
