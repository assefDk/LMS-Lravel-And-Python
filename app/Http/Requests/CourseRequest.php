<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize()
    {
        return true; // ممكن لاحقاً نربطها بالـ Policy
    }

    public function rules()
    {
        $courseId = $this->route('course')?->id ?? null;

        return [
            'title'       => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:courses,slug,' . $courseId,
            'price'       => 'required|integer|min:0',
            'status'      => 'required|in:draft,published,archived',
            'language'    => 'required|string|max:5',
            'level'       => 'nullable|string|max:255',
            'thumbnail'   => 'nullable|string|max:255',
            'promo_video' => 'nullable|string|max:255',
            'teacher_id'  => 'required|exists:users,id',
        ];
    }
}
