<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassesTeachersController extends Controller
{
    /**
     * Display the classes and teachers management page.
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $status = $request->get('status');
        $search = $request->get('search');

        // Build query for classes with teachers
        $query = SchoolClass::with(['teacher', 'students']);

        // Apply status filter
        if ($status) {
            switch ($status) {
                case 'assigned':
                    $query->whereHas('teacher');
                    break;
                case 'unassigned':
                    $query->whereDoesntHave('teacher');
                    break;
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
            }
        }

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                      $teacherQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('subject', 'like', "%{$search}%");
                  });
            });
        }

        // Get paginated results
        $classes = $query->withCount('students')
                        ->orderBy('name')
                        ->paginate(15)
                        ->appends($request->query());

        // Calculate statistics
        $totalClasses = SchoolClass::count();
        $totalTeachers = Teacher::count();
        $assignedClasses = SchoolClass::whereHas('teacher')->count();
        $unassignedClasses = SchoolClass::whereDoesntHave('teacher')->count();

        return view('classes-teachers.index', compact(
            'classes',
            'totalClasses',
            'totalTeachers',
            'assignedClasses',
            'unassignedClasses'
        ));
    }

    /**
     * Show detailed view of a specific class with teacher information.
     */
    public function show(SchoolClass $class)
    {
        $class->load(['teacher', 'students']);
        
        return view('classes-teachers.show', compact('class'));
    }

    /**
     * Get statistics for the dashboard.
     */
    public function getStatistics()
    {
        return response()->json([
            'total_classes' => SchoolClass::count(),
            'total_teachers' => Teacher::count(),
            'assigned_classes' => SchoolClass::whereHas('teacher')->count(),
            'unassigned_classes' => SchoolClass::whereDoesntHave('teacher')->count(),
            'active_classes' => SchoolClass::where('is_active', true)->count(),
            'inactive_classes' => SchoolClass::where('is_active', false)->count(),
        ]);
    }

    /**
     * Export classes and teachers data.
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        $classes = SchoolClass::with(['teacher', 'students'])
                             ->withCount('students')
                             ->get();

        if ($format === 'csv') {
            return $this->exportToCsv($classes);
        }

        // Add other export formats as needed
        return response()->json(['error' => 'Unsupported format'], 400);
    }

    /**
     * Export data to CSV format.
     */
    private function exportToCsv($classes)
    {
        $filename = 'classes_teachers_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($classes) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Class ID',
                'Class Name',
                'Teacher Name',
                'Teacher Subject',
                'Students Count',
                'Status',
                'Created At'
            ]);

            // CSV data
            foreach ($classes as $class) {
                fputcsv($file, [
                    $class->id,
                    $class->name,
                    $class->teacher ? $class->teacher->name : 'Not Assigned',
                    $class->teacher ? $class->teacher->subject : 'N/A',
                    $class->students_count,
                    $class->is_active ? 'Active' : 'Inactive',
                    $class->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk assign teachers to classes.
     */
    public function bulkAssign(Request $request)
    {
        $request->validate([
            'assignments' => 'required|array',
            'assignments.*.class_id' => 'required|exists:school_classes,id',
            'assignments.*.teacher_id' => 'required|exists:teachers,id',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->assignments as $assignment) {
                SchoolClass::where('id', $assignment['class_id'])
                          ->update(['teacher_id' => $assignment['teacher_id']]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Teachers assigned successfully'
        ]);
    }

    /**
     * Get available teachers for assignment.
     */
    public function getAvailableTeachers()
    {
        $teachers = Teacher::select('id', 'name', 'subject')
                          ->orderBy('name')
                          ->get();

        return response()->json($teachers);
    }

    /**
     * Get class details with teacher and students.
     */
    public function getClassDetails(SchoolClass $class)
    {
        $class->load(['teacher', 'students']);
        
        return response()->json([
            'class' => $class,
            'teacher' => $class->teacher,
            'students_count' => $class->students->count(),
            'students' => $class->students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                ];
            })
        ]);
    }
}
