<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Assign Teacher to Class</h2>
                <p class="mt-2 text-lg text-gray-600">Select a teacher to assign to <span class="font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">{{ $class->name }}</span></p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <div>
                    <div class="text-lg font-bold text-gray-900">{{ $class->name }}</div>
                    <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">Class ID: {{ $class->id }}</div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="card-modern p-8 animate-slide-up">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900">Teacher Assignment Form</h3>
                    <p class="mt-2 text-gray-600">Choose a teacher and configure class settings</p>
                </div>

                <form action="{{ route('teachers.assign-to-class', $class) }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- Teacher Selection -->
                    <div>
                        <label for="teacher_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tie mr-2 text-indigo-500"></i>Select Teacher
                        </label>
                        <select id="teacher_id" name="teacher_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">-- Choose a teacher --</option>
                            
                            @if($teachers->count() > 0)
                                <optgroup label="Available Teachers (Not assigned to any class)">
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">
                                            {{ $teacher->name }} - {{ $teacher->subject }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                            
                            @php($assignedTeachers = $allTeachers->filter(function($t) { return $t->classes->count() > 0; }))
                            @if($assignedTeachers->count() > 0)
                                <optgroup label="Currently Assigned Teachers (Will be reassigned)">
                                    @foreach($assignedTeachers as $teacher)
                                        <option value="{{ $teacher->id }}">
                                            {{ $teacher->name }} - {{ $teacher->subject }} 
                                            (Currently: {{ $teacher->classes->pluck('name')->join(', ') }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        @error('teacher_id') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                        
                        @if($teachers->count() === 0 && $assignedTeachers->count() === 0)
                            <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-2"></i>
                                    <p class="text-sm text-yellow-800">
                                        No teachers available. 
                                        <a href="{{ route('teachers.create') }}" class="font-medium underline hover:no-underline">Create a new teacher</a> first.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Class Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-toggle-on mr-2 text-indigo-500"></i>Class Status
                        </label>
                        <div class="flex items-center space-x-3">
                            <label class="flex items-center">
                                <input type="checkbox" id="is_active" name="is_active" value="1" 
                                       class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Mark class as Active</span>
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Active classes will appear in attendance and scheduling systems
                        </p>
                    </div>

                    <!-- Current Class Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-blue-900 mb-2">Class Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-blue-700 font-medium">Class Name:</span>
                                <span class="text-blue-900">{{ $class->name }}</span>
                            </div>
                            <div>
                                <span class="text-blue-700 font-medium">Current Status:</span>
                                <span class="text-blue-900">
                                    @if($class->is_active)
                                        <i class="fas fa-check-circle text-green-500 mr-1"></i>Active
                                    @else
                                        <i class="fas fa-pause-circle text-gray-500 mr-1"></i>Inactive
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-blue-700 font-medium">Students:</span>
                                <span class="text-blue-900">{{ $class->students->count() }} enrolled</span>
                            </div>
                        </div>
                        @if($class->teacher)
                            <div class="mt-2 pt-2 border-t border-blue-200">
                                <span class="text-blue-700 font-medium">Current Teacher:</span>
                                <span class="text-blue-900">{{ $class->teacher->name }} ({{ $class->teacher->subject }})</span>
                                <span class="text-xs text-blue-600 ml-2">Will be replaced</span>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Dashboard
                        </a>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-sm transition-colors">
                            <i class="fas fa-user-check mr-2"></i>
                            Assign Teacher
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('teachers.create') }}" 
                   class="flex items-center p-4 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-md transition-all">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user-plus text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Add New Teacher</h4>
                        <p class="text-xs text-gray-500">Create a new teacher profile</p>
                    </div>
                </a>
                
                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center p-4 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-md transition-all">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">View All Teachers</h4>
                        <p class="text-xs text-gray-500">Manage teacher profiles</p>
                    </div>
                </a>
                
                <a href="{{ route('schedules.create', ['class_id' => $class->id]) }}" 
                   class="flex items-center p-4 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-md transition-all">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-calendar-plus text-purple-600"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Create Schedule</h4>
                        <p class="text-xs text-gray-500">Set up class timetable</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const teacherSelect = document.getElementById('teacher_id');
        const form = document.querySelector('form');

        // Add visual feedback when teacher is selected
        teacherSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                // Show a preview of the selection
                showNotification(`Selected: ${selectedOption.text}`, 'info');
            }
        });

        // Add confirmation before form submission
        form.addEventListener('submit', function(e) {
            const selectedTeacher = teacherSelect.options[teacherSelect.selectedIndex];
            if (!selectedTeacher.value) {
                e.preventDefault();
                showNotification('Please select a teacher first!', 'error');
                return;
            }

            const teacherName = selectedTeacher.text.split(' - ')[0];
            const className = '{{ $class->name }}';

            if (!confirm(`Are you sure you want to assign ${teacherName} to ${className}?`)) {
                e.preventDefault();
            }
        });

        // Auto-check active status if teacher is selected
        teacherSelect.addEventListener('change', function() {
            const activeCheckbox = document.getElementById('is_active');
            if (this.value && !activeCheckbox.checked) {
                activeCheckbox.checked = true;
                showNotification('Class will be marked as active', 'info');
            }
        });
    });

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
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    </script>
</x-app-layout>
