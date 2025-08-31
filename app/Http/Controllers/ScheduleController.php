<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Activity;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = ClassSchedule::with(['class', 'teacher'])->orderBy('date')->orderBy('start_time')->paginate(10);
        return view('components.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        return view('components.schedules.create', compact('classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $schedule = ClassSchedule::create($validated);

        // Log recent activity
        $className = SchoolClass::find($validated['school_class_id'])->name ?? 'Class';
        $teacherName = Teacher::find($validated['teacher_id'])->name ?? 'Teacher';
        Activity::create([
            'type' => 'schedule',
            'message' => "Schedule updated: {$className} with {$teacherName} on {$validated['date']} ({$validated['start_time']} - {$validated['end_time']})",
            'description' => 'Schedule created/updated via ScheduleController',
        ]);

        return redirect()->route('schedules.index')->with('success', 'Schedule created successfully.');
    }
}


