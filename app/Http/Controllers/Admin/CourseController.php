<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Services\CourseService;

class CourseController extends Controller
{
 

    public function index()
    {
        $courses = Course::latest()->paginate(16);
        return view('admin.courses.index', compact('courses'));
    }

 


    
}
