<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Teacher Dashboard</h1>
                <p class="mt-2 text-gray-600">Good {{ now()->format('A') === 'AM' ? 'morning' : (now()->format('A') === 'PM' && now()->format('H') < 18 ? 'afternoon' : 'evening') }}, {{ Auth::user()->name }}! Ready to inspire minds today?</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Today's Date</p>
                    <p class="text-lg font-semibold text-gray-900">{{ now()->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- My Classes -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">My Classes</p>
                                <p class="text-3xl font-bold text-gray-900">6</p>
                                <p class="text-sm text-primary-600 flex items-center mt-2">
                                    <i class="fas fa-chalkboard mr-1"></i>
                                    3 active today
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-primary rounded-lg flex items-center justify-center">
                                <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Students -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">My Students</p>
                                <p class="text-3xl font-bold text-gray-900">156</p>
                                <p class="text-sm text-success-600 flex items-center mt-2">
                                    <i class="fas fa-users mr-1"></i>
                                    Across all classes
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-success rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Attendance -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Today's Attendance</p>
                                <p class="text-3xl font-bold text-gray-900">91.2%</p>
                                <p class="text-sm text-success-600 flex items-center mt-2">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    +3.4% vs yesterday
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-warning rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Tasks -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending Tasks</p>
                                <p class="text-3xl font-bold text-gray-900">4</p>
                                <p class="text-sm text-warning-600 flex items-center mt-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    2 due today
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-danger rounded-lg flex items-center justify-center">
                                <i class="fas fa-tasks text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule and Class Status -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Today's Schedule -->
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Today's Schedule</h3>
                            <span class="badge-primary">{{ now()->format('l') }}</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="space-y-0">
                            <div class="p-4 border-l-4 border-success-400 bg-success-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Mathematics - Grade 10A</h4>
                                        <p class="text-sm text-gray-600">Room 101 • 32 students</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-success-700">8:00 - 9:00 AM</p>
                                        <span class="badge-success">In Progress</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4 border-l-4 border-primary-400 bg-primary-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Algebra - Grade 9B</h4>
                                        <p class="text-sm text-gray-600">Room 103 • 28 students</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-primary-700">10:00 - 11:00 AM</p>
                                        <span class="badge-primary">Next</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4 border-l-4 border-gray-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Statistics - Grade 11C</h4>
                                        <p class="text-sm text-gray-600">Room 105 • 25 students</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-700">2:00 - 3:00 PM</p>
                                        <span class="badge bg-gray-100 text-gray-700">Upcoming</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-100 p-4">
                            <a href="#" class="text-sm text-primary-600 hover:text-primary-800 font-medium">View full schedule</a>
                        </div>
                    </div>
                </div>

                <!-- Class Performance -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Class Performance Overview</h3>
                    </div>
                    <div class="card-body">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 bg-success-500 rounded-full"></div>
                                    <div>
                                        <p class="font-medium text-gray-900">Grade 10A - Mathematics</p>
                                        <p class="text-sm text-gray-500">Average Attendance: 94.2%</p>
                                    </div>
                                </div>
                                <span class="badge-success">Excellent</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 bg-warning-500 rounded-full"></div>
                                    <div>
                                        <p class="font-medium text-gray-900">Grade 9B - Algebra</p>
                                        <p class="text-sm text-gray-500">Average Attendance: 87.1%</p>
                                    </div>
                                </div>
                                <span class="badge-warning">Good</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 bg-danger-500 rounded-full"></div>
                                    <div>
                                        <p class="font-medium text-gray-900">Grade 11C - Statistics</p>
                                        <p class="text-sm text-gray-500">Average Attendance: 76.8%</p>
                                    </div>
                                </div>
                                <span class="badge-danger">Needs Attention</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <a href="{{ route('attendance.records') }}" class="btn-primary w-full">
                                <i class="fas fa-chart-line mr-2"></i>
                                View Detailed Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <a href="{{ route('attendance.index') }}" class="group">
                            <div class="p-6 border border-gray-200 rounded-lg hover:border-primary-300 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                                        <i class="fas fa-calendar-plus text-primary-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Take Attendance</h4>
                                        <p class="text-sm text-gray-500">Mark today's attendance</p>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('students.index') }}" class="group">
                            <div class="p-6 border border-gray-200 rounded-lg hover:border-success-300 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-success-100 rounded-lg flex items-center justify-center group-hover:bg-success-200 transition-colors">
                                        <i class="fas fa-users text-success-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Manage Students</h4>
                                        <p class="text-sm text-gray-500">View and edit student info</p>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('attendance.records') }}" class="group">
                            <div class="p-6 border border-gray-200 rounded-lg hover:border-warning-300 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-warning-100 rounded-lg flex items-center justify-center group-hover:bg-warning-200 transition-colors">
                                        <i class="fas fa-chart-bar text-warning-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">View Reports</h4>
                                        <p class="text-sm text-gray-500">Attendance analytics</p>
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
