<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Create New Class</h2>
                <p class="mt-1 text-sm text-gray-600">Add a new class to your institution</p>
            </div>
            <a href="{{ route('classes.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Classes
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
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

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Class Information</h3>
                    <p class="mt-1 text-sm text-gray-600">Enter the details for the new class</p>
                </div>

                <form action="{{ route('classes.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- Class Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-graduation-cap mr-2 text-indigo-500"></i>Class Name
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}" 
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                               placeholder="e.g. Grade 10-A, Mathematics Advanced, etc."
                               required>
                        @error('name') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                    </div>

                    <!-- Teacher Assignment (Optional) -->
                    <div>
                        <label for="teacher_id" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tie mr-2 text-indigo-500"></i>Assign Teacher (Optional)
                        </label>
                        <select name="teacher_id" id="teacher_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- No teacher assigned --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} - {{ $teacher->subject }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                        @enderror
                        
                        @if($teachers->count() === 0)
                            <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-2"></i>
                                    <p class="text-sm text-yellow-800">
                                        No available teachers. 
                                        <a href="{{ route('teachers.create') }}" class="font-medium underline hover:no-underline">Create a teacher</a> first.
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
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       value="1" 
                                       {{ old('is_active') ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Mark class as Active</span>
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Active classes will appear in attendance and scheduling systems
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <a href="{{ route('classes.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-sm transition-colors">
                            <i class="fas fa-plus mr-2"></i>
                            Create Class
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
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
                
                <a href="{{ route('students.create') }}" 
                   class="flex items-center p-4 bg-white border border-gray-200 rounded-lg hover:border-indigo-300 hover:shadow-md transition-all">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user-graduate text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Add New Student</h4>
                        <p class="text-xs text-gray-500">Register a new student</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
