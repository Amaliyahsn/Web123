<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        $userCourseIds = auth()->user()
            ->transaksi()
            ->where('status', 'success')
            ->pluck('course_id')
            ->toArray();

        return view('dashboard', compact('courses', 'userCourseIds'));
    }
}
