<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ $title }}</h2>
        <p class="mt-2 text-lg text-gray-600">{{ $description }}</p>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="card-modern p-12 text-center animate-fade-in">
            <!-- Icon -->
            <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl">
                @switch($title)
                    @case('Assignments')
                        <i class="fas fa-tasks text-white text-4xl"></i>
                        @break
                    @case('Results')
                        <i class="fas fa-chart-bar text-white text-4xl"></i>
                        @break
                    @case('Events')
                        <i class="fas fa-calendar-star text-white text-4xl"></i>
                        @break
                    @default
                        <i class="fas fa-rocket text-white text-4xl"></i>
                @endswitch
            </div>

            <!-- Title -->
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $title }} Coming Soon!</h1>
            
            <!-- Description -->
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                {{ $description }}. This feature is currently under development and will be available soon.
            </p>

            <!-- Features Preview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                @switch($title)
                    @case('Assignments')
                        <div class="p-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                            <i class="fas fa-plus-circle text-blue-400 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-white mb-2">Create Assignments</h3>
                            <p class="text-sm text-white/80">Easily create and distribute assignments to students</p>
                        </div>
                        <div class="p-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                            <i class="fas fa-check-circle text-green-400 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-white mb-2">Track Progress</h3>
                            <p class="text-sm text-white/80">Monitor student submission and completion rates</p>
                        </div>
                        <div class="p-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                            <i class="fas fa-star text-purple-400 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-white mb-2">Grade & Feedback</h3>
                            <p class="text-sm text-white/80">Provide grades and detailed feedback to students</p>
                        </div>
                        @break
                    @case('Results')
                        <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-200">
                            <i class="fas fa-chart-line text-emerald-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Performance Analytics</h3>
                            <p class="text-sm text-gray-600">Detailed analytics and performance insights</p>
                        </div>
                        <div class="p-6 bg-orange-50 rounded-2xl border border-orange-200">
                            <i class="fas fa-trophy text-orange-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Grade Management</h3>
                            <p class="text-sm text-gray-600">Comprehensive grade tracking and reporting</p>
                        </div>
                        <div class="p-6 bg-indigo-50 rounded-2xl border border-indigo-200">
                            <i class="fas fa-file-export text-indigo-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Report Generation</h3>
                            <p class="text-sm text-gray-600">Generate detailed progress and result reports</p>
                        </div>
                        @break
                    @case('Events')
                        <div class="p-6 bg-pink-50 rounded-2xl border border-pink-200">
                            <i class="fas fa-calendar-plus text-pink-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Event Planning</h3>
                            <p class="text-sm text-gray-600">Plan and organize school events and activities</p>
                        </div>
                        <div class="p-6 bg-cyan-50 rounded-2xl border border-cyan-200">
                            <i class="fas fa-bell text-cyan-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Notifications</h3>
                            <p class="text-sm text-gray-600">Send event notifications to students and staff</p>
                        </div>
                        <div class="p-6 bg-yellow-50 rounded-2xl border border-yellow-200">
                            <i class="fas fa-users text-yellow-600 text-2xl mb-4"></i>
                            <h3 class="font-semibold text-gray-900 mb-2">Attendance Tracking</h3>
                            <p class="text-sm text-gray-600">Track event attendance and participation</p>
                        </div>
                        @break
                @endswitch
            </div>

            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <span class="text-sm font-medium text-gray-600">Development Progress</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3 max-w-md mx-auto">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-3 rounded-full animate-pulse" style="width: 65%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">65% Complete</p>
            </div>

            <!-- Call to Action -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dashboard') }}" 
                   class="btn-modern inline-flex items-center px-6 py-3 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-arrow-left mr-3"></i>
                    Back to Dashboard
                </a>
                <button onclick="notifyMe()" 
                        class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-2xl transition-all duration-300 hover:shadow-md">
                    <i class="fas fa-bell mr-3"></i>
                    Notify When Ready
                </button>
            </div>

            <!-- Timeline -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Expected Timeline</h3>
                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-8">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-sm text-gray-600">Planning Complete</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                        <span class="text-sm text-gray-600">Development in Progress</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                        <span class="text-sm text-gray-600">Testing & Launch</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function notifyMe() {
            // Simple notification system - you can enhance this
            if ('Notification' in window) {
                Notification.requestPermission().then(function (permission) {
                    if (permission === 'granted') {
                        new Notification('EduManage Pro', {
                            body: 'You will be notified when {{ $title }} is ready!',
                            icon: '/favicon.ico'
                        });
                    }
                });
            } else {
                alert('You will be notified when {{ $title }} is ready!');
            }
        }
    </script>
</x-app-layout>
