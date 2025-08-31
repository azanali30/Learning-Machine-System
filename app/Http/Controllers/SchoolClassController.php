<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Activity;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of all classes
     */
    public function index(Request $request)
    {
        $query = SchoolClass::with(['teacher', 'students'])
            ->withCount('students');

        // Filter by status if requested
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by teacher assignment
        if ($request->filled('assignment')) {
            if ($request->assignment === 'assigned') {
                $query->whereNotNull('teacher_id');
            } elseif ($request->assignment === 'unassigned') {
                $query->whereNull('teacher_id');
            }
        }

        // Search by class name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $classes = $query->orderBy('name')->paginate(15);
        
        // Get statistics for the header
        $stats = [
            'total' => SchoolClass::count(),
            'active' => SchoolClass::where('is_active', true)->count(),
            'assigned' => SchoolClass::whereNotNull('teacher_id')->count(),
            'unassigned' => SchoolClass::whereNull('teacher_id')->count(),
        ];

        return view('components.classes.index', compact('classes', 'stats'));
    }

    /**
     * Show the form for creating a new class
     */
    public function create()
    {
        $teachers = Teacher::whereDoesntHave('classes')->get();
        return view('components.classes.create', compact('teachers'));
    }

    /**
     * Store a newly created class
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:school_classes,name',
            'teacher_id' => 'nullable|exists:teachers,id',
            'is_active' => 'boolean',
        ]);

        // Remove teacher from any previous class if assigning
        if ($request->teacher_id) {
            SchoolClass::where('teacher_id', $request->teacher_id)->update(['teacher_id' => null]);
        }

        $class = SchoolClass::create([
            'name' => $request->name,
            'teacher_id' => $request->teacher_id,
            'is_active' => $request->boolean('is_active', false),
        ]);

        Activity::create([
            'type' => 'class',
            'message' => "Class {$class->name} was created",
            'description' => "Class {$class->name} was created",
        ]);

        return redirect()->route('classes.index')->with('success', 'Class created successfully!');
    }

    /**
     * Display the specified class
     */
    public function show(SchoolClass $class)
    {
        $class->load(['teacher', 'students']);
        return view('components.classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified class
     */
    public function edit(SchoolClass $class)
    {
        $teachers = Teacher::all();
        return view('components.classes.edit', compact('class', 'teachers'));
    }

    /**
     * Update the specified class
     */
    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:school_classes,name,' . $class->id,
            'teacher_id' => 'nullable|exists:teachers,id',
            'is_active' => 'boolean',
        ]);

        // Remove teacher from any previous class if changing assignment
        if ($request->teacher_id && $request->teacher_id != $class->teacher_id) {
            SchoolClass::where('teacher_id', $request->teacher_id)->update(['teacher_id' => null]);
        }

        $class->update([
            'name' => $request->name,
            'teacher_id' => $request->teacher_id,
            'is_active' => $request->boolean('is_active', $class->is_active),
        ]);

        Activity::create([
            'type' => 'class',
            'message' => "Class {$class->name} was updated",
            'description' => "Class {$class->name} was updated",
        ]);

        return redirect()->route('classes.index')->with('success', 'Class updated successfully!');
    }

    /**
     * Remove the specified class
     */
    public function destroy(SchoolClass $class)
    {
        $className = $class->name;
        
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->route('classes.index')->with('error', 'Cannot delete class with enrolled students!');
        }

        $class->delete();

        Activity::create([
            'type' => 'class',
            'message' => "Class {$className} was deleted",
            'description' => "Class {$className} was deleted",
        ]);

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully!');
    }
}
