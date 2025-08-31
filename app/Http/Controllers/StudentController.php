<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;

use App\Models\Student;
use App\Models\Activity;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
    $query = Student::with('class');

    // Filter by class if selected
    if ($request->filled('class_id')) {
        $query->where('class_id', $request->class_id);
    }

    $students = $query->latest()->get();
    $classes = \App\Models\SchoolClass::all(); // For dropdown

    return view('components.students.index', compact('students', 'classes'));
    }

    public function show(Student $student)
{
    return view('components.students.show', compact('student'));
}

    public function create()
    {
        $classes = SchoolClass::all();
        return view('components.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:students,email',
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $student = Student::create($request->all());

        Activity::create([
            'type' => 'student',
            'message' => "Student {$student->name} was created",
            'description' => "Student {$student->name} was created",
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        return view('components.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:students,email,' . $student->id,
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $student->update($request->all());

        Activity::create([
            'type' => 'student',
            'message' => "Student {$student->name} was updated",
            'description' => "Student {$student->name} was updated",
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $studentName = $student->name;
        $student->delete();

        Activity::create([
            'type' => 'student',
            'message' => "Student {$studentName} was deleted",
            'description' => "Student {$studentName} was deleted",
        ]);

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
    