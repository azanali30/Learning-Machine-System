<x-app-layout>
    <x-slot name="header">
        <h2 style="color:gray;" class="text-xl font-semibold">Mark Attendance</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <form method="GETa" action="{{ route('attendance.index') }}">
            <label for="class_id" class="block mb-2">Select Class:</label>
            <select name="class_id" id="class_id" class="mb-4 w-full border p-2">
                <option value="">-- Select Class --</option>

                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Load Students</button>
        </form>

        @if($students->count())
            <form method="POST" action="{{ route('attendance.store') }}" class="mt-6">
                @csrf
                <input type="hidden" name="class_id" value="{{ request('class_id') }}">

                <div class="mb-4">
                    <label for="date" class="block text-sm font-medium">Date</label>
                    <input type="date" name="date" class="mt-1 w-full border rounded p-2" required>
                </div>

                <table class="min-w-full table-auto border-collapse border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2 text-left">Student Name</th>
                            <th class="border p-2 text-center">Present</th>
                            <th class="border p-2 text-center">Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td class="border p-2">{{ $student->name }}</td>
                                <td class="border p-2 text-center">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="1" required>
                                </td>
                                <td class="border p-2 text-center">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="0">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6">
                    <button class="bg-green-600 text-dark py-2 px-4 rounded hover:bg-green-700">Submit Attendance</button>
                </div>
            </form>
        @else
            <p class="mt-6 text-gray-600">Please select a class to load students.</p>
        @endif
    </div>
</x-app-layout>
