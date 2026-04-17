<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'course_id'  => 'required|exists:courses,id',
            'title'      => 'required|string|max:255',
            'description'=> 'nullable|string',
            'due_at'     => 'nullable|date',
            'max_score'  => 'nullable|integer|min:1',
        ];
    }
}
