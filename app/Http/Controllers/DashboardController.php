<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; 
use App\Models\Teacher; 
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count(); 

        $today = now()->toDateString();

        // Attendance calculation
        $presentCount = Attendance::whereDate('date', $today)
                        ->where('present', 1) // yahan tumhare column ka naam "present" hai
                        ->count();

        $attendancePercentage = $totalStudents > 0 
            ? ($presentCount / $totalStudents) * 100 
            : 0;

        // Attendance change vs yesterday
        $yesterday = now()->subDay()->toDateString();
        $presentYesterday = Attendance::whereDate('date', $yesterday)
            ->where('present', 1)
            ->count();
        $attendanceYesterday = $totalStudents > 0
            ? ($presentYesterday / $totalStudents) * 100
            : 0;
        $attendanceDelta = round($attendancePercentage - $attendanceYesterday, 1);
        $attendanceDeltaText = ($attendanceDelta >= 0 ? '+' : '') . number_format($attendanceDelta, 1) . '% from yesterday';

        // Recent activities
        $recentActivities = Activity::latest()->take(8)->get();

        // Teachers created this month
        $teachersThisMonth = Teacher::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        // Students month-over-month change (based on new registrations)
        $studentsThisMonth = Student::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();
        $studentsLastMonth = Student::whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();
        $studentMoMChange = $studentsLastMonth > 0
            ? round((($studentsThisMonth - $studentsLastMonth) / $studentsLastMonth) * 100, 1)
            : 0.0;
        $studentMoMChangeText = ($studentMoMChange >= 0 ? '+' : '') . number_format($studentMoMChange, 1) . '% from last month';

        // Active classes and teacher-class mapping
        $activeClassesCount = SchoolClass::where('is_active', true)->count();
        $classesWithTeachers = SchoolClass::with(['teacher', 'students'])
            ->withCount('students')
            ->orderBy('name')
            ->take(10)
            ->get();

        // Total classes count for pagination info
        $totalClassesCount = SchoolClass::count();

        // Sab variables ek hi return me pass karo
        return view('dashboard.admin', compact(
            'totalStudents',
            'totalTeachers',
            'attendancePercentage',
            'recentActivities',
            'teachersThisMonth',
            'studentMoMChangeText',
            'attendanceDeltaText',
            'activeClassesCount',
            'classesWithTeachers',
            'totalClassesCount'
        ));
    }

    public function attendanceTrends(\Illuminate\Http\Request $request)
    {
        $range = (int)($request->get('range', 7));
        if (!in_array($range, [7, 30, 90])) {
            $range = 7;
        }

        $totalStudents = Student::count();
        $labels = [];
        $data = [];
        $candles = [];

        $prev = null;
        for ($i = $range - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $labels[] = now()->subDays($i)->format('M d');

            $presentCount = Attendance::whereDate('date', $date)
                ->where('present', 1)
                ->count();

            $percentage = $totalStudents > 0 ? round(($presentCount / $totalStudents) * 100, 2) : 0;
            $data[] = $percentage;

            // Build simple OHLC candle using previous close for open
            $open = $prev === null ? $percentage : $prev;
            $close = $percentage;
            $high = max($open, $close);
            $low = min($open, $close);
            $candles[] = [
                'o' => $open,
                'h' => $high,
                'l' => $low,
                'c' => $close,
            ];
            $prev = $percentage;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
            'candles' => $candles,
        ]);
    }
}