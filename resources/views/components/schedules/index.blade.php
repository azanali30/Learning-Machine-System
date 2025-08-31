<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">Class Schedules</h2>
                <p class="text-sm text-gray-500 mt-1">Manage today's classes and timings.</p>
            </div>
            <a href="{{ route('schedules.create') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Add Schedule</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-md bg-green-50 border border-green-200 text-green-700">{{ session('success') }}</div>
        @endif

        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($schedules as $sch)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $sch->date->format('M d, Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $sch->class->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $sch->teacher->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $sch->start_time->format('H:i') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $sch->end_time->format('H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No schedules found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $schedules->links() }}
        </div>
    </div>
</x-app-layout>


