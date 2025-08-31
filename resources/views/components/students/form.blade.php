<!-- resources/views/components/students/form.blade.php -->
@props(['action', 'method' => 'POST', 'student' => null, 'classes'])

<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $student->name ?? '') }}"
                class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" placeholder="e.g. Ali Raza" required>
        </div>

        <div>
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $student->email ?? '') }}"
                class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" placeholder="e.g. ali@example.com" required>
        </div>

        <div class="md:col-span-2">
            <label for="class_id" class="block font-medium text-sm text-gray-700">Class</label>
            <select name="class_id" id="class_id" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ (old('class_id', $student->class_id ?? '') == $class->id) ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2">
        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 shadow-sm">
            {{ $method === 'PUT' ? 'Update' : 'Add' }} Student
        </button>
    </div>
</form>
