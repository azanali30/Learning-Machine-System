<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">All Students</h2>
                <p class="mt-2 text-lg text-gray-600">Manage student profiles and class assignments</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('students.create') }}"
                   class="btn-modern inline-flex items-center px-6 py-3 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-user-plus mr-3"></i>
                    Add New Student
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6 animate-slide-up">
            <nav class="flex items-center space-x-3 text-sm" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-indigo-600 transition-colors duration-200">
                    <i class="fas fa-home mr-1"></i>Dashboard
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900 font-medium">Students</span>
            </nav>
        </div>

        <form method="GET" action="{{ route('students.index') }}" class="mb-8 card p-6 animate-slide-up">
            <div class="flex flex-col md:flex-row gap-6 items-end">
                <div class="flex-1">
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-indigo-500"></i>Filter by Class
                    </label>
                    <select name="class_id" id="class_id" class="w-full border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="">-- All Classes --</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="btn-modern px-6 py-3 text-white rounded-xl">
                        <i class="fas fa-search mr-2"></i>Apply Filter
                    </button>
                    <a href="{{ route('students.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-300 hover:shadow-md">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                </div>
            </div>
        </form>

        <div class="card p-6 animate-scale-in">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900">Students Directory</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $students->count() }} students found</p>
            </div>
            <div class="overflow-x-auto">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-1">
                    <table class="min-w-full bg-white rounded-xl overflow-hidden">
                        <thead class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">#</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">Student Details</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold uppercase tracking-wider">Class</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($students as $student)
                                <tr class="hover:bg-blue-50 transition-all duration-200 group">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                            {{ $loop->iteration }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold shadow-lg group-hover:shadow-xl transition-all duration-300">
                                                {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-gray-900">{{ $student->name }}</div>
                                                <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">Student ID: {{ $student->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                            <span class="text-sm text-gray-700">{{ $student->email }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($student->class)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                                <i class="fas fa-graduation-cap mr-2"></i>{{ $student->class->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>No Class
                                            </span>
                                        @endif
                                    </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2 justify-end">
                                        <a href="{{ route('students.edit', $student->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-red-50 text-red-700 hover:bg-red-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
