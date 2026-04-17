<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Services\AssignmentService;

class AssignmentController extends Controller
{
     protected $service;

    public function __construct(AssignmentService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $assignments = $this->service->listAssignments();
        return view('admin.assignments.index', compact('assignments'));
    }

    public function show($id)
    {
        $assignment = $this->service->getAssignment($id);
        return view('admin.assignments.show', compact('assignment'));
    }

    public function store(AssignmentRequest $request)
    {
        $this->service->createAssignment($request->validated());
        return redirect()->route('admin.assignments.index')->with('success', 'Assignment created!');
    }

    public function update(AssignmentRequest $request, Assignment $assignment)
    {
        $this->service->updateAssignment($assignment, $request->validated());
        return redirect()->route('admin.assignments.index')->with('success', 'Assignment updated!');
    }

    public function destroy(Assignment $assignment)
    {
        $this->service->deleteAssignment($assignment);
        return redirect()->route('admin.assignments.index')->with('success', 'Assignment deleted!');
    }
}
