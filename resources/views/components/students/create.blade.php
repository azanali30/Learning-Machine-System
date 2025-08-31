<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">Add Student</h2>
                <p class="text-sm text-gray-500 mt-1">Create a student profile and assign a class.</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium border border-gray-300 text-gray-700 hover:bg-gray-50">Back to list</a>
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
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">Student Details</h3>
            </div>
            <div class="p-6">
                <x-students.form :action="route('students.store')" :classes="$classes" />
            </div>
        </div>
    </div>
</x-app-layout>
