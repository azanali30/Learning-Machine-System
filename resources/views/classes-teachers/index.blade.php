<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Classes & Teachers</h2>
        <p class="mt-2 text-lg text-gray-600">Manage class assignments and teacher allocations</p>
    </x-slot>

    <div class="space-y-8">
        <!-- Header Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-fade-in">
            <div>
                <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Classes & Teachers Management
                </h2>
                <p class="mt-2 text-lg text-gray-600">Comprehensive overview of all classes and their assigned teachers</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('classes.create') }}" 
                   class="btn-modern inline-flex items-center px-6 py-3 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-3"></i>
                    Add New Class
                </a>
                <a href="{{ route('teachers.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-user-plus mr-3"></i>
                    Add Teacher
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-slide-up">
            <div class="card p-6 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-600">Total Classes</p>
                        <p class="text-3xl font-bold text-blue-900">{{ $totalClasses ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-school text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="card p-6 bg-gradient-to-br from-green-50 to-green-100 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-green-600">Total Teachers</p>
                        <p class="text-3xl font-bold text-green-900">{{ $totalTeachers ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="card p-6 bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-orange-600">Assigned Classes</p>
                        <p class="text-3xl font-bold text-orange-900">{{ $assignedClasses ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user-check text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="card p-6 bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-purple-600">Unassigned Classes</p>
                        <p class="text-3xl font-bold text-purple-900">{{ $unassignedClasses ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-500 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card p-6 animate-slide-up">
            <form method="GET" action="{{ route('classes-teachers.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-blue-500"></i>Filter by Status
                    </label>
                    <select name="status" id="status" class="w-full border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <option value="">All Classes</option>
                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="unassigned" {{ request('status') == 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-blue-500"></i>Search
                    </label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Search classes or teachers..." 
                           class="w-full border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="btn-modern px-6 py-3 text-white rounded-xl">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="{{ route('classes-teachers.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-300 hover:shadow-md">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Classes & Teachers Table -->
        <div class="card p-6 animate-scale-in">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Classes & Teachers Directory</h3>
                    <p class="text-sm text-gray-600 mt-1">Manage class assignments and teacher allocations</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="refreshTable()" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-300 hover:shadow-md">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <button onclick="exportData()" class="px-4 py-2 text-sm bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-xl transition-all duration-300 hover:shadow-md">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-1">
                    <table class="min-w-full bg-white rounded-xl overflow-hidden">
                        <thead class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">Class Details</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">Assigned Teacher</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold uppercase tracking-wider">Students</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100" id="classTableBody">
                            @forelse(($classes ?? collect()) as $class)
                                <tr class="hover:bg-blue-50 transition-all duration-200 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                                <i class="fas fa-graduation-cap text-white text-lg"></i>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-gray-900">{{ $class->name }}</div>
                                                <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">Class ID: {{ $class->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($class->teacher)
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                                    {{ strtoupper(substr($class->teacher->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $class->teacher->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $class->teacher->subject ?? 'No subject' }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-user-slash text-gray-400"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm text-gray-500 italic">No teacher assigned</div>
                                                    <div class="text-xs text-red-500">Requires assignment</div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                            <i class="fas fa-users mr-2"></i>{{ $class->students_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($class->is_active ?? true)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                                <i class="fas fa-check-circle mr-2"></i>Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                                <i class="fas fa-pause-circle mr-2"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            @if(!$class->teacher)
                                                <a href="{{ route('teachers.assign-form', $class) }}" 
                                                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors">
                                                    <i class="fas fa-user-plus mr-1"></i>Assign Teacher
                                                </a>
                                            @else
                                                <a href="{{ route('teachers.assign-form', $class) }}" 
                                                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-lg transition-colors">
                                                    <i class="fas fa-user-edit mr-1"></i>Change Teacher
                                                </a>
                                            @endif
                                            <a href="{{ route('classes.show', $class) }}" 
                                               class="inline-flex items-center px-3 py-2 text-sm font-medium text-green-600 hover:text-green-800 hover:bg-green-50 rounded-lg transition-colors">
                                                <i class="fas fa-eye mr-1"></i>View
                                            </a>
                                            <a href="{{ route('classes.edit', $class) }}" 
                                               class="inline-flex items-center px-3 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition-colors">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center space-y-4">
                                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-school text-gray-400 text-3xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-lg font-medium text-gray-900">No classes found</p>
                                                <p class="text-sm text-gray-500 mt-1">Create your first class to get started</p>
                                            </div>
                                            <a href="{{ route('classes.create') }}" 
                                               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                                                <i class="fas fa-plus mr-2"></i>Create Class
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(isset($classes) && $classes->hasPages())
                <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-6">
                    <div class="text-sm text-gray-500">
                        Showing {{ $classes->firstItem() }} to {{ $classes->lastItem() }} of {{ $classes->total() }} results
                    </div>
                    {{ $classes->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function refreshTable() {
            window.location.reload();
        }

        function exportData() {
            // Add export functionality here
            alert('Export functionality will be implemented');
        }
    </script>
</x-app-layout>
