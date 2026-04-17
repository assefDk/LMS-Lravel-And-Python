<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use getID3;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
   
    public function index($id)
    {
        set_selected_course_id($id);

        $course = Course::with('lessons')->findOrFail($id);
        $lessons = $course->lessons;
        
        return view('teacher.lessons.index', compact('course', 'lessons'));
    }

    public function create($id)
    {
        return view('teacher.lessons.create', ['course_id' => $id]);
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'order'        => 'required|integer|min:1',
            'title'        => 'required|string|max:255',
            'file'         => 'nullable|file|mimes:mp4,pdf|max:40960',
            'course_id'    => 'required|exists:courses,id',
        ]);

        $data = [
            'course_id'    => $request->course_id,
            'title'        => $request->title,
            'position'     => $request->order,
            'duration'     => null,
            'content_path' => null,
        ];

        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $path = $file->store('lessons', 'public');
            $data['content_path'] = $path;

            // حساب مدة الفيديو بدون FFmpeg
            if ($file->getClientOriginalExtension() === 'mp4') {

                $fullPath = storage_path('app/public/' . $path);

                $getID3 = new getID3;
                $info = $getID3->analyze($fullPath);

                $data['duration'] = isset($info['playtime_seconds'])
                    ? (int) $info['playtime_seconds']
                    : null;
            }
        }

        Lesson::create($data);

        return redirect()
            ->route('teacher.lessons.index', ['id' => $data['course_id']])
            ->with('success', 'تم إنشاء الدرس بنجاح.');
    }
    


    public function edit($id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('teacher.lessons.edit', compact('lesson'));
    }


    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
    
        $request->validate([
            'order'        => 'required|integer|min:1',
            'title'        => 'required|string|max:255',
            'file'         => 'nullable|file|mimes:mp4,pdf|max:40960',
            'course_id'    => 'required|exists:courses,id',
        ]);
    
        $data = [
            'course_id'    => $request->course_id,
            'title'        => $request->title,
            'position'     => $request->order,
        ];
    
        if ($request->hasFile('file')) {
    
            $file = $request->file('file');
            $path = $file->store('lessons', 'public');
            $data['content_path'] = $path;
            $data['duration'] = null;
    
            // حساب مدة الفيديو إذا كان mp4
            if ($file->getClientOriginalExtension() === 'mp4') {
    
                $fullPath = storage_path('app/public/' . $path);
    
                $getID3 = new getID3;
                $info = $getID3->analyze($fullPath);
    
                $data['duration'] = isset($info['playtime_seconds'])
                    ? (int) $info['playtime_seconds']
                    : null;
            }
        }
    
        $lesson->update($data);
    
        return redirect()
            ->route('teacher.lessons.index', ['id' => $lesson->course_id])
            ->with('success', 'تم تعديل الدرس بنجاح.');
    }
    
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);
        $courseId = $lesson->course_id;
    
        // حذف الملف من التخزين إذا كان موجود
        if ($lesson->content_path && Storage::disk('public')->exists($lesson->content_path)) {
            Storage::disk('public')->delete($lesson->content_path);
        }
    
        // حذف الدرس من قاعدة البيانات
        $lesson->delete();
    
        return redirect()
            ->route('teacher.lessons.index', ['id' => $courseId])
            ->with('success', 'تم حذف الدرس بنجاح.');
    }




}
