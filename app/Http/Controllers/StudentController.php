<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['class', 'section'])->paginate(10);

        return inertia('Students/Index', [
            'students' => [
                'data' => StudentResource::collection($students),
                'links' => $students->links(),
            ],
        ]);
    }
}
