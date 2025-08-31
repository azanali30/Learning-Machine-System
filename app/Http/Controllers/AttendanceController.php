<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Activity;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function records(Request $request)
{ 
    $query = Attendance::with(['student.class']);

    if ($request->filled('class_id')) {
        $query->whereHas('student', function ($q) use ($request) {
            $q->where('class_id', $request->class_id);
        });
    }

    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    $records = $query->get();
    $presentCount = $records->where('present', 1)->count();
    $absentCount = $records->where('present', 0)->count();
    $classes = SchoolClass::all();

    return view('attendance.records', compact('records', 'classes', 'presentCount', 'absentCount'));
}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index(Request $request)
{
    $classes = SchoolClass::all();
    $students = collect(); // Empty collection by default

    if ($request->filled('class_id')) {
        $students = Student::where('class_id', $request->class_id)->get();
    }

    return view('attendance.index', compact('classes', 'students'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $firstStudentId = is_array($request->attendance) ? array_key_first($request->attendance) : null;
        $className = null;
        if ($firstStudentId) {
            $firstStudent = Student::with('class')->find($firstStudentId);
            $className = optional($firstStudent->class)->name;
        }

        foreach ($request->attendance as $studentId => $present) {
            Attendance::create([
                'student_id' => $studentId,
                'date' => now(),
                'present' => $present,
            ]);
        }

        Activity::create([
            'type' => 'attendance',
            'message' => 'Attendance submitted' . ($className ? " for {$className}" : ''),
            'description' => 'Attendance submitted' . ($className ? " for {$className}" : ''),
        ]);

        return back()->with('success', 'Attendance recorded.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function destroy(Attendance $attendance)
    {
        //
    }
    
}


