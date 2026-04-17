<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('teacher_id', auth()->id())
                ->withCount('enrollments') 
                ->get();
                // dd($courses);
        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('teacher.courses.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug',
            'status' => 'required|in:draft,published,archived',
            'language' => 'required|string|max:5',
            'level' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'promo_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200', // 50MB max
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails/courses', 'public');
        }

        if ($request->hasFile('promo_video')) {
            $validated['promo_video'] = $request->file('promo_video')->store('videos/courses', 'public');
        }

        $course = new Course();
        $course->teacher_id = auth()->id();
        $course->title = $validated['title'];
        $course->slug = $validated['slug'];
        $course->status = $validated['status'];
        $course->language = $validated['language'] ?? 'ar';
        $course->level = $validated['level'] ?? null;
        $course->thumbnail = $validated['thumbnail'] ?? null;
        $course->promo_video = $validated['promo_video'] ?? null;
        $course->save();

        return redirect()->route('teacher.courses.index')
            ->with('success', 'تم إنشاء الدورة بنجاح.');
    }
    
    public function edit($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        return view('teacher.courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $course->id,
            'status' => 'required|in:draft,published,archived',
            'language' => 'nullable|string|max:5',
            'level' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'promo_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200',
            'delete_thumbnail' => 'nullable|boolean',
        ]);

        // Handle thumbnail deletion
        if ($request->input('delete_thumbnail')) {
            if ($course->thumbnail) {
                \Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = null;
        } elseif ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                \Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails/courses', 'public');
        } else {
            $validated['thumbnail'] = $course->thumbnail;
        }

        // Handle promo video
        if ($request->hasFile('promo_video')) {
            if ($course->promo_video) {
                \Storage::disk('public')->delete($course->promo_video);
            }
            $validated['promo_video'] = $request->file('promo_video')->store('videos/courses', 'public');
        } else {
            $validated['promo_video'] = $course->promo_video;
        }

        $course->title = $validated['title'];
        $course->slug = $validated['slug'];
        $course->status = $validated['status'];
        $course->language = $validated['language'] ?? 'ar';
        $course->level = $validated['level'] ?? null;
        $course->thumbnail = $validated['thumbnail'];
        $course->promo_video = $validated['promo_video'];
        $course->save();

        return redirect()->route('teacher.courses.index')
            ->with('success', 'تم تحديث الدورة بنجاح.');
    }


   
    public function destroy($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);

        // Delete thumbnail if exists
        if ($course->thumbnail) {
            \Storage::disk('public')->delete($course->thumbnail);
        }

        // Delete promo video if exists
        if ($course->promo_video) {
            \Storage::disk('public')->delete($course->promo_video);
        }

        $course->delete();

        return redirect()->route('teacher.courses.index')
            ->with('success', 'تم حذف الدورة بنجاح.');
    }






    
}
