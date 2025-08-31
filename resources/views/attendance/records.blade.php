<x-app-layout>
    <x-slot name="header">
        <h2 style="color:gray;" class="text-xl font-semibold">Attendance Records</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4">
        <!-- Class + Date Filter Form -->
        <form method="GET" action="{{ route('attendance.records') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <!-- Class Dropdown -->
            <div>
                <label for="class_id" class="block text-sm font-medium text-gray-700">Select Class:</label>
                <select name="class_id" id="class_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">-- All Classes --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date Picker -->
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700">Select Date:</label>
                <input type="date" name="date" id="date" value="{{ request('date') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
            </div>

            <!-- Filter Button -->
            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 w-full sm:w-auto">
                    Filter
                </button>
            </div>
        </form>

        @if(isset($presentCount) && isset($absentCount))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <div class="text-sm text-gray-500">Total Records</div>
                <div class="text-2xl font-semibold text-gray-900">{{ $presentCount + $absentCount }}</div>
            </div>
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <div class="text-sm text-gray-500">Present</div>
                <div class="text-2xl font-semibold text-green-600">{{ $presentCount }}</div>
            </div>
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <div class="text-sm text-gray-500">Absent</div>
                <div class="text-2xl font-semibold text-red-600">{{ $absentCount }}</div>
            </div>
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <div class="text-sm text-gray-500">Attendance %</div>
                <div class="text-2xl font-semibold text-indigo-600">
                    {{ ($presentCount + $absentCount) > 0 ? number_format(($presentCount / ($presentCount + $absentCount)) * 100, 1) : 0 }}%
                </div>
            </div>
        </div>
        @endif

        <!-- Attendance Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-600">Date</th>
                        <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-600">Student Name</th>
                        <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-600">Class</th>
                        <th class="border px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $attendance)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $attendance->date }}</td>
                            <td class="border px-4 py-2">{{ $attendance->student->name ?? 'N/A' }}</td>
                            <td class="border px-4 py-2">{{ $attendance->student->class->name ?? 'N/A' }}</td>
                            <td class="border px-4 py-2">
                                @if($attendance->present)
                                    <span class="text-green-600 font-semibold">Present</span>
                                @else
                                    <span class="text-red-600 font-semibold">Absent</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-gray-500">No attendance records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
