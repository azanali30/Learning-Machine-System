<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ActivityController;

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
            ->middleware('guest')
            ->name('login');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard route (auto-redirects by role)
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return view('dashboard.admin');
        } elseif ($role === 'teacher') {
            return view('dashboard.teacher');
        } else {
            return view('dashboard.student');
        }
    })->name('dashboard');

    // Attendance routes
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
});
Route::get('/students/create', [StudentController::class, 'index'])->name('students.create');
Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');

Route::resource('students', \App\Http\Controllers\StudentController::class);


Route::get('/attendance/records', [AttendanceController::class, 'records'])->name('attendance.records');
Route::resource('/students', StudentController::class);
Route::resource('/teachers', TeacherController::class);
Route::resource('/classes', SchoolClassController::class);
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('schedules', ScheduleController::class)->only(['index','create','store']);
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');

    // Teacher assignment routes
    Route::get('/assign-teacher/{class}', [TeacherController::class, 'showAssignForm'])->name('teachers.assign-form');
    Route::post('/assign-teacher/{class}', [TeacherController::class, 'assignToClass'])->name('teachers.assign-to-class');

    // Classes & Teachers management routes
    Route::get('/classes-teachers', [App\Http\Controllers\ClassesTeachersController::class, 'index'])->name('classes-teachers.index');
    Route::get('/classes-teachers/{class}', [App\Http\Controllers\ClassesTeachersController::class, 'show'])->name('classes-teachers.show');
    Route::get('/classes-teachers/statistics', [App\Http\Controllers\ClassesTeachersController::class, 'getStatistics'])->name('classes-teachers.statistics');
    Route::get('/classes-teachers/export', [App\Http\Controllers\ClassesTeachersController::class, 'export'])->name('classes-teachers.export');
    Route::post('/classes-teachers/bulk-assign', [App\Http\Controllers\ClassesTeachersController::class, 'bulkAssign'])->name('classes-teachers.bulk-assign');
    Route::get('/classes-teachers/available-teachers', [App\Http\Controllers\ClassesTeachersController::class, 'getAvailableTeachers'])->name('classes-teachers.available-teachers');
    Route::get('/classes-teachers/{class}/details', [App\Http\Controllers\ClassesTeachersController::class, 'getClassDetails'])->name('classes-teachers.details');

    // Future routes for new sections
    Route::get('/assignments', function() { return view('coming-soon', ['title' => 'Assignments', 'description' => 'Manage student assignments and homework']); })->name('assignments.index');
    Route::get('/results', function() { return view('coming-soon', ['title' => 'Results', 'description' => 'View and manage student results and grades']); })->name('results.index');
    Route::get('/events', function() { return view('coming-soon', ['title' => 'Events', 'description' => 'Manage school events and activities']); })->name('events.index');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/attendance-trends', [DashboardController::class, 'attendanceTrends'])->name('dashboard.attendance-trends');
});




require __DIR__.'/auth.php';
