<x-app-layout>
    <x-slot name="header">
        <h2 style="color:gray;" class="text-xl font-semibold">Assign Class to {{ $teacher->name }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        @if(session('success'))
            <div class="mb-4 p-2 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <form action="{{ route('teachers.assign-class.store', $teacher) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="class_id" class="block font-medium text-sm text-gray-700">Select Class</label>
                <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    <option value="">-- Choose a class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
                @error('class_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center">
                <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="is_active" class="ml-2 block text-sm text-gray-700">Mark class as Active</label>
            </div>

            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 shadow-sm">Assign</button>
                <a href="{{ route('teachers.index') }}" class="ml-2 inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>


