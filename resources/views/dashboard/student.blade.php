<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Student Dashboard</h1>
                <p class="mt-2 text-gray-600">Hello {{ Auth::user()->name }}! Track your academic progress and stay updated.</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Academic Year</p>
                    <p class="text-lg font-semibold text-gray-900">2023-2024</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Attendance Rate -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Attendance Rate</p>
                                <p class="text-3xl font-bold text-gray-900">94.2%</p>
                                <p class="text-sm text-success-600 flex items-center mt-2">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    +2.1% this month
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-success rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Classes -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Classes</p>
                                <p class="text-3xl font-bold text-gray-900">8</p>
                                <p class="text-sm text-primary-600 flex items-center mt-2">
                                    <i class="fas fa-chalkboard mr-1"></i>
                                    This semester
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-primary rounded-lg flex items-center justify-center">
                                <i class="fas fa-book text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Present Days -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Present Days</p>
                                <p class="text-3xl font-bold text-gray-900">142</p>
                                <p class="text-sm text-gray-600 flex items-center mt-2">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Out of 151 days
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-warning rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-check text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Absent Days -->
                <div class="stat-card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Absent Days</p>
                                <p class="text-3xl font-bold text-gray-900">9</p>
                                <p class="text-sm text-danger-600 flex items-center mt-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    5.8% total absences
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-danger rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-times text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule and Attendance Overview -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Today's Schedule -->
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Today's Classes</h3>
                            <span class="badge-primary">{{ now()->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="space-y-0">
                            <div class="p-4 border-l-4 border-success-400 bg-success-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Mathematics</h4>
                                        <p class="text-sm text-gray-600">Mr. Johnson • Room 101</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-success-700">8:00 - 9:00 AM</p>
                                        <span class="badge-success">Present</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4 border-l-4 border-primary-400 bg-primary-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">English Literature</h4>
                                        <p class="text-sm text-gray-600">Ms. Davis • Room 205</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-primary-700">10:00 - 11:00 AM</p>
                                        <span class="badge-primary">In Progress</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4 border-l-4 border-gray-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Physics</h4>
                                        <p class="text-sm text-gray-600">Dr. Wilson • Lab 3</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-700">2:00 - 3:00 PM</p>
                                        <span class="badge bg-gray-100 text-gray-700">Upcoming</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-100 p-4">
                            <a href="#" class="text-sm text-primary-600 hover:text-primary-800 font-medium">View full timetable</a>
                        </div>
                    </div>
                </div>

                <!-- Monthly Attendance Chart -->
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Monthly Attendance</h3>
                            <select class="text-sm border-gray-300 rounded-lg">
                                <option>November 2024</option>
                                <option>October 2024</option>
                                <option>September 2024</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center mb-4">
                            <div class="text-center">
                                <i class="fas fa-chart-pie text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-500">Attendance Chart</p>
                                <p class="text-sm text-gray-400">Visual representation will appear here</p>
                            </div>
                        </div>
                        
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-success-600">18</p>
                                <p class="text-xs text-gray-500">Present</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-danger-600">2</p>
                                <p class="text-xs text-gray-500">Absent</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-warning-600">1</p>
                                <p class="text-xs text-gray-500">Late</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subject-wise Attendance and Announcements -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Subject-wise Attendance -->
                <div class="lg:col-span-2 card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Subject-wise Attendance</h3>
                    </div>
                    <div class="card-body">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-calculator text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Mathematics</p>
                                        <p class="text-sm text-gray-500">Mr. Johnson</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">96.8%</p>
                                    <div class="w-20 bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-success-500 h-2 rounded-full" style="width: 96.8%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-book text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">English Literature</p>
                                        <p class="text-sm text-gray-500">Ms. Davis</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">92.3%</p>
                                    <div class="w-20 bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-success-500 h-2 rounded-full" style="width: 92.3%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-atom text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Physics</p>
                                        <p class="text-sm text-gray-500">Dr. Wilson</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">89.7%</p>
                                    <div class="w-20 bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-warning-500 h-2 rounded-full" style="width: 89.7%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <a href="{{ route('attendance.records') }}" class="btn-primary w-full">
                                <i class="fas fa-chart-line mr-2"></i>
                                View Detailed Records
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Announcements -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Announcements</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="space-y-4 p-6">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-bullhorn text-primary-600 text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900">Math test scheduled for next Friday</p>
                                    <p class="text-xs text-gray-500">2 hours ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-warning-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-calendar text-warning-600 text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900">Holiday on November 25th</p>
                                    <p class="text-xs text-gray-500">1 day ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-success-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-trophy text-success-600 text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900">Science fair next month</p>
                                    <p class="text-xs text-gray-500">3 days ago</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-100 p-4">
                            <a href="#" class="text-sm text-primary-600 hover:text-primary-800 font-medium">View all announcements</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
