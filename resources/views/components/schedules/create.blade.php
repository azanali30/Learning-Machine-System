<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">Add Class Schedule</h2>
                <p class="text-sm text-gray-500 mt-1">Select class, teacher, date and time window.</p>
            </div>
            <a href="{{ route('schedules.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium border border-gray-300 text-gray-700 hover:bg-gray-50">Back to list</a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-red-700">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
            <form action="{{ route('schedules.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Class</label>
                        <select name="school_class_id" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                            <option value="">Select class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Teacher</label>
                        <select name="teacher_id" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                            <option value="">Select teacher</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" name="date" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4 md:col-span-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Time</label>
                            <input type="time" name="start_time" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Time</label>
                            <input type="time" name="end_time" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('schedules.index') }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">Add Schedule</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


