<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Activity;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->paginate(12);
        return view('components.teachers.index_new', compact('teachers'));
    }

    public function create()
    {
        return view('components.teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:teachers,email',
            'subject' => 'required|string|max:255',
        ]);

        $teacher = Teacher::create($request->all());

        Activity::create([
            'type' => 'teacher',
            'message' => "Teacher {$teacher->name} joined",
            'description' => "Teacher {$teacher->name} joined",
        ]);


        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully!');
    }

    public function edit(Teacher $teacher)
    {
        return view('components.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:teachers,email,' . $teacher->id,
            'subject' => 'required|string|max:255',
        ]);

        $teacher->update($request->all());

        Activity::create([
            'type' => 'teacher',
            'message' => "Teacher {$teacher->name} was updated",
            'description' => "Teacher {$teacher->name} was updated",
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacherName = $teacher->name;
        $teacher->delete();

        Activity::create([
            'type' => 'teacher',
            'message' => "Teacher {$teacherName} was deleted",
            'description' => "Teacher {$teacherName} was deleted",
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully!');
    }

    /**
     * Show the form for assigning a teacher to a specific class
     */
    public function showAssignForm(SchoolClass $class)
    {
        $teachers = Teacher::whereDoesntHave('classes')->get(); // Only unassigned teachers
        $allTeachers = Teacher::all(); // All teachers for changing assignment

        return view('components.teachers.assign-to-class', compact('class', 'teachers', 'allTeachers'));
    }

    /**
     * Assign a teacher to a specific class
     */
    public function assignToClass(Request $request, SchoolClass $class)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'is_active' => 'boolean',
        ]);

        // Remove teacher from any previous class assignment
        $teacher = Teacher::findOrFail($request->teacher_id);
        SchoolClass::where('teacher_id', $teacher->id)->update(['teacher_id' => null]);

        // Assign teacher to the new class
        $class->update([
            'teacher_id' => $request->teacher_id,
            'is_active' => $request->boolean('is_active', false),
        ]);

        Activity::create([
            'type' => 'teacher',
            'message' => "Teacher {$teacher->name} assigned to class {$class->name}",
            'description' => "Teacher {$teacher->name} assigned to class {$class->name}",
        ]);

        return redirect()->route('dashboard')->with('success', "Teacher {$teacher->name} successfully assigned to {$class->name}!");
    }
}
