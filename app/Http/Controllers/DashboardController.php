<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'totalUsers'    => User::count(),
                'totalCourses'  => Course::count(),
                'totalEnrolls'  => Enrollment::count(),
                'recentUsers'   => User::latest()->take(5)->get(),
                'recentCourses' => Course::with('teacher')->latest()->take(5)->get(),
            ]);
        }

        if ($user->isTeacher()) {
            return view('dashboard.teacher', [
                'myCourses'      => Course::where('user_id', $user->id)->withCount('enrollments')->latest()->get(),
                'totalStudents'  => Enrollment::whereHas('course', fn($q) => $q->where('user_id', $user->id))->count(),
                'totalCourses'   => Course::where('user_id', $user->id)->count(),
            ]);
        }

        // Student
        return view('dashboard.student', [
            'enrolledCourses' => $user->enrolledCourses()->with('teacher')->latest()->get(),
            'allCourses'      => Course::where('status', 'published')
                                       ->whereNotIn('id', $user->enrolledCourses()->pluck('courses.id'))
                                       ->with('teacher')->latest()->take(6)->get(),
        ]);
    }
}