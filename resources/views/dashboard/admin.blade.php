<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-br from-indigo-50 to-purple-100 border border-indigo-200 rounded-2xl p-6 shadow-lg animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gradient bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Admin Dashboard</h1>
                    <p class="mt-2 text-lg text-indigo-700">Welcome back! Here's what's happening at your institution.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-indigo-600">Today's Date</p>
                        <p class="text-lg font-semibold text-indigo-900">{{ now()->format('M d, Y') }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-calendar-day text-white text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in">
                <!-- Total Students -->
                <div class="stat-card p-6 group">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Students</p>
                            <p class="text-3xl font-bold text-gray-900 mb-2">{{ $totalStudents }}</p>
                            <div class="flex items-center text-sm">
                                <div class="flex items-center px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                    <i class="fas fa-arrow-up mr-1 text-xs"></i>
                                    <span class="font-medium">{{ $studentMoMChangeText }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Teachers -->
                <div class="stat-card p-6 group">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Teachers</p>
                            <p class="text-3xl font-bold text-gray-900 mb-2">{{ $totalTeachers }}</p>
                            <div class="flex items-center text-sm">
                                <div class="flex items-center px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                    <i class="fas fa-arrow-up mr-1 text-xs"></i>
                                    <span class="font-medium">+{{ $teachersThisMonth }} new this month</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Today's Attendance -->
                <div class="stat-card p-6 group">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-600 mb-1">Today's Attendance</p>
                            <p class="text-3xl font-bold text-gray-900 mb-2">{{ number_format($attendancePercentage, 1) }}%</p>
                            <div class="flex items-center text-sm">
                                <div class="flex items-center px-2 py-1 bg-orange-100 text-orange-700 rounded-full">
                                    <i class="fas fa-chart-line mr-1 text-xs"></i>
                                    <span class="font-medium">{{ $attendanceDeltaText }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Active Classes -->
                <div class="stat-card p-6 group">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-600 mb-1">Active Classes</p>
                            <p class="text-3xl font-bold text-gray-900 mb-2">{{ $activeClassesCount ?? 0 }}</p>
                            <div class="flex items-center text-sm">
                                <div class="flex items-center px-2 py-1 bg-purple-100 text-purple-700 rounded-full">
                                    <i class="fas fa-clock mr-1 text-xs"></i>
                                    <span class="font-medium">In session now</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-school text-white text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 animate-slide-up">

                <!-- Attendance Trends Chart -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 border border-blue-200 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-blue-900">Attendance Trends</h3>
                            <p class="text-sm text-blue-700 mt-1">Track attendance patterns over time</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <select class="text-sm border-blue-300 rounded-xl px-3 py-2 bg-white shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option>Last 7 days</option>
                                <option>Last 30 days</option>
                                <option>Last 90 days</option>
                            </select>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="h-64 rounded-2xl bg-white p-4 border border-blue-200 shadow-inner">
                            <canvas id="attendanceChart" class="w-full h-full text-gray-800"></canvas>
                        </div>
                        <div class="mt-4 flex items-center gap-2">
                            <button data-range="7" class="range-btn px-4 py-2 text-sm rounded-xl border-2 border-blue-300 text-blue-800 hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-300 bg-white">7D</button>
                            <button data-range="30" class="range-btn px-4 py-2 text-sm rounded-xl border-2 border-blue-300 text-blue-800 hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-300 bg-white">30D</button>
                            <button data-range="90" class="range-btn px-4 py-2 text-sm rounded-xl border-2 border-blue-300 text-blue-800 hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-300 bg-white">90D</button>
                        </div>
                    </div>
                </div>
<!-- Recent Activities -->
<div class="bg-gradient-to-br from-green-50 to-emerald-100 border border-green-200 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300">
    <div class="p-6 border-b border-green-200">
        <h3 class="text-lg font-semibold text-green-900">Recent Activities</h3>
        <p class="text-sm text-green-700 mt-1">Latest system activities and updates</p>
    </div>
    <div class="p-0">
        <div class="space-y-4 p-6">
            @php($items = $recentActivities ?? collect())
            @forelse($items as $activity)
                <div class="flex items-start space-x-3 p-3 bg-white rounded-xl border border-green-100 hover:border-green-300 transition-all duration-300">
                    <!-- Icon based on activity type -->
                    @switch($activity->type)
                        @case('student')
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-plus text-green-600 text-sm"></i>
                            </div>
                            @break

                        @case('teacher')
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-tie text-blue-600 text-sm"></i>
                            </div>
                            @break

                        @case('attendance')
                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-check text-orange-600 text-sm"></i>
                            </div>
                            @break

                        @default
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-info text-gray-600 text-sm"></i>
                            </div>
                    @endswitch

                    <!-- Activity content -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 font-medium">{{ $activity->message }}</p>
                        <p class="text-xs text-green-600">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-history text-green-500 text-lg"></i>
                    </div>
                    <p class="text-sm text-green-600">No recent activities found.</p>
                </div>
            @endforelse
        </div>

        <div class="border-t border-green-200 p-4 bg-green-50 rounded-b-2xl">
            <a href="{{ route('activities.index') }}" class="text-sm text-green-700 hover:text-green-900 font-medium flex items-center">
                <span>View all activities</span>
                <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
    </div>
</div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-purple-50 to-violet-100 border border-purple-200 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 animate-slide-up">
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-purple-900">Quick Actions</h3>
                    <p class="text-sm text-purple-700 mt-1">Frequently used actions for efficient management</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="{{ route('students.create') }}" class="group">
                        <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl hover:border-blue-400 hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-user-plus text-white text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Add Student</h4>
                                    <p class="text-sm text-blue-600 font-medium">Register new student</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('teachers.create') }}" class="group">
                        <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-2xl hover:border-green-400 hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Add Teacher</h4>
                                    <p class="text-sm text-green-600 font-medium">Register new teacher</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('attendance.index') }}" class="group">
                        <div class="p-6 bg-gradient-to-br from-orange-50 to-orange-100 border-2 border-orange-200 rounded-2xl hover:border-orange-400 hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-calendar-plus text-white text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Take Attendance</h4>
                                    <p class="text-sm text-orange-600 font-medium">Mark today's attendance</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('attendance.records') }}" class="group">
                        <div class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-2xl hover:border-purple-400 hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-chart-bar text-white text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">View Reports</h4>
                                    <p class="text-sm text-purple-600 font-medium">Attendance analytics</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<script>
// Dynamic functionality for Classes & Teachers table
function refreshClassTable() {
    // Add loading state
    const refreshBtn = event.target;
    const originalText = refreshBtn.innerHTML;
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Refreshing...';
    refreshBtn.disabled = true;

    // Simulate refresh (you can replace this with actual AJAX call)
    setTimeout(() => {
        refreshBtn.innerHTML = originalText;
        refreshBtn.disabled = false;

        // Show success message
        showNotification('Classes table refreshed successfully!', 'success');
    }, 1000);
}

function assignTeacher(classId) {
    // Show notification and redirect to assignment form
    showNotification(`Opening teacher assignment for class ${classId}`, 'info');

    // Redirect to the specific assignment form for this class
    window.location.href = `/assign-teacher/${classId}`;
}

function changeTeacher(classId) {
    // Show notification and redirect to assignment form (same form handles both assign and change)
    showNotification(`Opening teacher change for class ${classId}`, 'info');

    // Redirect to the same assignment form (it handles both new assignments and changes)
    window.location.href = `/assign-teacher/${classId}`;
}

function viewClassDetails(classId) {
    // This would typically open a modal or redirect to class details
    showNotification(`Opening details for class ${classId}`, 'info');

    // For now, redirect to students page filtered by class (you can customize this)
    window.location.href = `{{ route('students.index') }}?class_id=${classId}`;
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;

    // Set colors based on type
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        warning: 'bg-yellow-500 text-white',
        info: 'bg-blue-500 text-white'
    };

    notification.className += ` ${colors[type] || colors.info}`;
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : type === 'warning' ? 'exclamation' : 'info'}-circle"></i>
            <span>${message}</span>
        </div>
    `;

    // Add to page
    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Add hover effects and animations
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth transitions to table rows
    const tableRows = document.querySelectorAll('#classTableBody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });

        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Add click-to-copy functionality for class IDs
    const classIds = document.querySelectorAll('[data-class-id]');
    classIds.forEach(element => {
        element.addEventListener('click', function() {
            const classId = this.getAttribute('data-class-id');
            navigator.clipboard.writeText(classId).then(() => {
                showNotification(`Class ID ${classId} copied to clipboard!`, 'success');
            });
        });
    });

    // Initialize Attendance Chart with proper colors
    const ctx = document.getElementById('attendanceChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Attendance %',
                    data: [85, 92, 78, 95, 88, 90, 87],
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#1F2937', // Dark gray for legend text
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            color: '#374151', // Dark gray for y-axis numbers
                            font: {
                                size: 11,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#374151', // Dark gray for x-axis labels
                            font: {
                                size: 11,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: '#E5E7EB'
                        }
                    }
                }
            }
        });
    }
});
</script>
