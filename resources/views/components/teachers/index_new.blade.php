<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between animate-fade-in">
            <div>
                <h2 class="text-3xl font-bold text-gradient bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">All Teachers</h2>
                <p class="mt-2 text-lg text-gray-600">Manage teaching staff and their subjects</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('teachers.create') }}"
                   class="btn-modern inline-flex items-center px-6 py-3 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 bg-gradient-to-r from-green-500 to-emerald-600">
                    <i class="fas fa-user-plus mr-3"></i>
                    Add New Teacher
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <div class="animate-slide-up bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl shadow-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-fade-in">
            <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-xl p-4 shadow-sm border border-green-200 hover:shadow-md transition-all duration-300">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-green-700">Total Teachers</p>
                        <p class="text-xl font-bold text-green-900">{{ $teachers->total() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-cyan-100 rounded-xl p-4 shadow-sm border border-blue-200 hover:shadow-md transition-all duration-300">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-blue-700">Subjects Covered</p>
                        <p class="text-xl font-bold text-blue-900">{{ $teachers->pluck('subject')->unique()->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-50 to-violet-100 rounded-xl p-4 shadow-sm border border-purple-200 hover:shadow-md transition-all duration-300">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-violet-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm text-purple-700">This Page</p>
                        <p class="text-xl font-bold text-purple-900">{{ $teachers->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teachers Grid -->
        <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl p-6 shadow-lg border border-blue-100 animate-scale-in">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Teaching Staff Directory</h3>
                    <p class="text-sm text-blue-700 mt-1">Complete list of all teachers and their specializations</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="refreshTable()" class="px-4 py-2 text-sm bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-xl transition-all duration-300 hover:shadow-md">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>

            @if($teachers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($teachers as $teacher)
                        <div class="bg-gradient-to-br from-white to-green-50 border border-green-200 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105 group hover:from-green-50 hover:to-emerald-100">
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-110">
                                    <span class="text-white font-bold text-xl">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-green-900">{{ $teacher->name }}</h4>
                                    <p class="text-sm text-green-600">Teacher ID: {{ $teacher->id }}</p>
                                </div>
                            </div>

                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-sm text-green-700">
                                    <i class="fas fa-envelope w-5 h-5 mr-3 text-green-500"></i>
                                    <span>{{ $teacher->email }}</span>
                                </div>
                                <div class="flex items-center text-sm text-green-700">
                                    <i class="fas fa-book w-5 h-5 mr-3 text-green-500"></i>
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full font-medium">{{ $teacher->subject }}</span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-2">
                                <a href="{{ route('teachers.edit', $teacher) }}"
                                   class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 rounded-xl transition-all duration-300 hover:shadow-md">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </a>
                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Delete this teacher?');" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-red-100 text-red-700 hover:bg-red-200 rounded-xl transition-all duration-300 hover:shadow-md">
                                        <i class="fas fa-trash mr-2"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chalkboard-teacher text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Teachers Found</h3>
                    <p class="text-gray-500 mb-6">Get started by adding your first teacher to the system.</p>
                    <a href="{{ route('teachers.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Add First Teacher
                    </a>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($teachers->hasPages())
            <div class="flex justify-center">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>

    <script>
        function refreshTable() {
            window.location.reload();
        }
    </script>
</x-app-layout>
