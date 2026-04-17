<?php

namespace App\Services;

use App\Repositories\CourseRepository;
use App\Models\Course;

class CourseService
{
    protected $repo;

    public function __construct(CourseRepository $repo)
    {
        $this->repo = $repo;
    }

    public function listCourses()
    {
        return $this->repo->all();
    }

    public function getCourse($id)
    {
        return $this->repo->find($id);
    }

    public function createCourse(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateCourse(Course $course, array $data)
    {
        return $this->repo->update($course, $data);
    }

    public function deleteCourse(Course $course)
    {
        return $this->repo->delete($course);
    }
}
