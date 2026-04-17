<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiJob;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'courses' => Course::count(),
            'students' => User::where('role', 'student')->count(),
        ];

        $latestTeachers = User::where('role', 'teacher')
            ->latest()
            ->take(5)
            ->get();

        $latestAiJobs = AiJob::latest()->take(8)->get();


        return view('admin.dashboard', [
            'stats' => $stats,
            'latestTeachers' => $latestTeachers,
            'latestAiJobs' => $latestAiJobs,
        ]);
        
    }
}





